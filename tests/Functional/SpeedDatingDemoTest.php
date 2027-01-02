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
use Symfony\Component\Clock\Test\ClockSensitiveTrait;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

final class SpeedDatingDemoTest extends WebTestCase
{
    use ClockSensitiveTrait;
    use InteractsWithLiveComponents;

    public function testThePageWaitsForTheVisitor(): void
    {
        $crawler = self::createClient()->request('GET', '/demos/live-component/speed-dating');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Countdown with Polling');
        self::assertSelectorTextSame('[aria-label="Speed dating"] h2', 'Luna');
        self::assertSelectorNotExists('[data-poll]');
    }

    public function testThePollingStopsWithTheCountdown(): void
    {
        $clock = self::mockTime('2027-02-14 20:00:00');
        $dating = $this->createLiveComponent('SpeedDating')->call('start');

        $crawler = $dating->render()->crawler();
        self::assertSame('0:30', $crawler->filter('[role="timer"]')->text());
        self::assertStringContainsString('read again', $crawler->filter('[role="status"]')->text());
        self::assertCount(1, $crawler->filter('[data-poll]'));

        $clock->sleep(11);
        $crawler = $dating->refresh()->render()->crawler();
        self::assertSame('0:19', $crawler->filter('[role="timer"]')->text());
        self::assertStringContainsString('awake at night', $crawler->filter('[role="status"]')->text());

        $clock->sleep(60);
        $crawler = $dating->refresh()->render()->crawler();
        self::assertSame('Time is up!', $crawler->filter('[role="status"]')->text());
        self::assertCount(0, $crawler->filter('[data-poll]'));
    }

    public function testTheEveningEndsWithTheChosenPeople(): void
    {
        $dating = $this->createLiveComponent('SpeedDating');

        foreach ([true, false, true] as $like) {
            $dating->call('start')->call('answer', ['like' => $like]);
        }

        self::assertSame('You want to see Luna and Rex again.', $dating->render()->crawler()->filter('[role="status"]')->text());
        self::assertSame('Luna', $dating->call('restart')->render()->crawler()->filter('h2')->text());
    }
}
