<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Tests\Functional;

use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

final class NearbySearchDemoTest extends WebTestCase
{
    use InteractsWithLiveComponents;

    private const URL = '/demos/map/nearby-search';

    public function testTheListAndTheMapShowTheSameNeighbors(): void
    {
        $crawler = self::createClient()->request('GET', self::URL);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Nearby Search');
        self::assertSelectorTextSame('[role="status"]', '8 neighbors within 4 km');
        self::assertSame($this->names($crawler), $this->markers($crawler));
    }

    /**
     * @param list<string> $expectedNames
     */
    #[TestWith(['distance=3&activities[]=swimming', ['Otto', 'Moss', 'Pearl', 'Nori']], 'both filters')]
    #[TestWith(['distance=0', ['Otto']], 'below the shortest distance')]
    #[TestWith(['distance=1&activities[]=taxes', []], 'an unknown activity')]
    public function testTheUrlRestoresTheSearch(string $query, array $expectedNames): void
    {
        $crawler = self::createClient()->request('GET', self::URL.'?'.$query);

        self::assertResponseIsSuccessful();
        self::assertSame($expectedNames, $this->names($crawler));
        self::assertSame($expectedNames, $this->markers($crawler));
    }

    public function testADistanceBeyondTheLongestOneIsReduced(): void
    {
        self::createClient()->request('GET', self::URL.'?distance=9999');

        self::assertSelectorTextSame('[role="status"]', '22 neighbors within 15 km');
    }

    public function testFiltersUpdateTheListTheMarkersAndTheCircle(): void
    {
        $search = $this->createLiveComponent('NearbySearch');
        $crawler = $search->set('distance', 8)->set('activities', ['climbing'])->render()->crawler();

        self::assertSame(['Misty', 'Pip', 'Ziggy', 'Bandit', 'Koa'], $this->names($crawler));
        self::assertSame($this->names($crawler), $this->markers($crawler));
        self::assertSame([8000], array_column($this->mapValue($crawler, 'circles'), 'radius'));
    }

    public function testTheExactPositionsStayOnTheServer(): void
    {
        self::createClient()->request('GET', self::URL.'?distance=15');

        self::assertStringNotContainsString('48.8574', (string) self::getClient()->getResponse()->getContent());
    }

    /**
     * @return list<string>
     */
    private function names(Crawler $crawler): array
    {
        return $crawler->filter('[id^="neighbor-"] strong')->each(static fn (Crawler $name): string => $name->text());
    }

    /**
     * @return list<string> The titles of the markers, without "You are here"
     */
    private function markers(Crawler $crawler): array
    {
        return \array_slice(array_column($this->mapValue($crawler, 'markers'), 'title'), 1);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function mapValue(Crawler $crawler, string $name): array
    {
        $json = $crawler->filter('[data-controller$="--map"]')->attr('data-symfony--ux-leaflet-map--map-'.$name.'-value');

        return json_decode((string) $json, true, flags: \JSON_THROW_ON_ERROR);
    }
}
