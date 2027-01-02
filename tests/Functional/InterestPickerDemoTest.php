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

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

final class InterestPickerDemoTest extends WebTestCase
{
    use InteractsWithLiveComponents;

    public function testThePageShowsGroupedOptions(): void
    {
        $crawler = self::createClient()->request('GET', '/demos/autocomplete/interest-picker');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Interest Picker');
        self::assertSame(['Get moving', 'Culture', 'At home'], $crawler->filter('select optgroup')->extract(['label']));
        self::assertSame(['swimming', 'jazz'], $crawler->filter('select optgroup option[selected]')->extract(['value']));
        self::assertSame(['Otto', 'Luna', 'Rex'], $this->names($crawler));
    }

    public function testTheClosestProfilesComeFirst(): void
    {
        $picker = $this->createLiveComponent('InterestPicker');
        $crawler = $picker->submitForm(['interest_picker_form' => ['interests' => ['gardening', 'reading', 'pottery']]])->render()->crawler();

        self::assertSame(['Hazel', 'Luna', 'Mochi'], $this->names($crawler));
        self::assertSame(['Gardening (in common)', 'Pottery (in common)', 'Reading (in common)', 'Cooking'], $crawler->filter('#profile-hazel li')->each(static fn (Crawler $interest): string => $interest->text()));
    }

    public function testWithoutInterestThereIsNoProfile(): void
    {
        $picker = $this->createLiveComponent('InterestPicker');
        $crawler = $picker->set('interest_picker_form.interests', [])->render()->crawler();

        self::assertSame([], $this->names($crawler));
        self::assertSame('Choose an interest to meet someone', $crawler->filter('[role="status"]')->text());
    }

    /**
     * @return list<string>
     */
    private function names(Crawler $crawler): array
    {
        return $crawler->filter('[id^="profile-"] strong')->each(static fn (Crawler $name): string => $name->text());
    }
}
