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

final class CompatibilityRadarDemoTest extends WebTestCase
{
    use InteractsWithLiveComponents;

    public function testThePageComparesTheVisitorWithLuna(): void
    {
        $crawler = self::createClient()->request('GET', '/demos/chartjs/compatibility-radar');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Compatibility Radar');
        self::assertSelectorTextSame('[role="status"]', '75% in common with Luna');
        self::assertSame(['You' => [3, 5, 3, 2, 3, 4], 'Luna' => [2, 4, 3, 4, 2, 5]], $this->chart($crawler));
    }

    public function testTheScoreAndTheChartFollowTheAnswers(): void
    {
        $crawler = $this->createLiveComponent('CompatibilityRadar')
            ->set('partner', 'rex')
            ->set('answers', ['adventure' => '5', 'humor' => '4', 'family' => '4', 'career' => '2', 'sport' => '5', 'calm' => '1'])
            ->render()
            ->crawler();

        self::assertSame('100% in common with Rex', $crawler->filter('[role="status"]')->text());
        self::assertSame(['You' => [5, 4, 4, 2, 5, 1], 'Rex' => [5, 4, 4, 2, 5, 1]], $this->chart($crawler));
    }

    /**
     * @param array<string, mixed> $answers
     */
    #[TestWith([[]], 'no answer')]
    #[TestWith([['humor' => -3, 'calm' => 'a lot', 'sport' => ['5']]], 'values out of range')]
    public function testEachAnswerStaysBetweenOneAndFive(array $answers): void
    {
        $crawler = $this->createLiveComponent('CompatibilityRadar')->set('answers', $answers)->render()->crawler();

        self::assertSame([1, 1, 1, 1, 1, 1], $this->chart($crawler)['You']);
    }

    /**
     * @return array<string, list<int>>
     */
    private function chart(Crawler $crawler): array
    {
        $view = json_decode((string) $crawler->filter('canvas')->attr('data-symfony--ux-chartjs--chart-view-value'), true, flags: \JSON_THROW_ON_ERROR);

        return array_column($view['data']['datasets'], 'data', 'label');
    }
}
