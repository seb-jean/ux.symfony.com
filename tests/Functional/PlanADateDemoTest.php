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
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

final class PlanADateDemoTest extends WebTestCase
{
    use InteractsWithLiveComponents;

    public function testThePageProposesADateInTheFuture(): void
    {
        self::createClient()->request('GET', '/demos/calendar-link/plan-a-date');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Plan a Date');
        self::assertSelectorTextContains('[aria-label="Invitation"]', 'Luna & Otto: a coffee in the garden');
        self::assertSelectorCount(4, '[aria-label="Invitation"] a');
    }

    public function testTheLinksAndTheMapFollowTheChoice(): void
    {
        $year = (int) date('Y') + 1;
        $crawler = $this->createLiveComponent('DatePlanner')
            ->set('spot', 'canal')
            ->set('start', $year.'-07-14T19:30')
            ->render()
            ->crawler();

        $google = urldecode((string) $crawler->selectLink('Google Calendar')->attr('href'));
        self::assertStringContainsString('Luna & Otto: a walk along the canal', $google);
        self::assertStringContainsString('dates='.$year.'0714T173000Z/'.$year.'0714T190000Z', $google, '7:30 PM in Paris is 5:30 PM UTC in summer.');

        $ics = file_get_contents((string) $crawler->selectLink('iCalendar (.ics)')->attr('href'));
        self::assertStringContainsString('BEGIN:VALARM', (string) $ics);

        $center = json_decode((string) $crawler->filter('[data-controller$="--map"]')->attr('data-symfony--ux-leaflet-map--map-center-value'), true, flags: \JSON_THROW_ON_ERROR);
        self::assertSame(['lat' => 48.8723, 'lng' => 2.3637], $center);
    }

    #[TestWith([''], 'an empty field')]
    #[TestWith(['2020-02-14T15:00'], 'a date in the past')]
    #[TestWith(['tomorrow'], 'another format')]
    public function testWithoutAValidDateThereIsNoInvitation(string $start): void
    {
        $crawler = $this->createLiveComponent('DatePlanner')->set('start', $start)->render()->crawler();

        self::assertSame('Pick a day and a time in the future.', $crawler->filter('[aria-label="Invitation"]')->text());
        self::assertCount(0, $crawler->filter('[aria-label="Invitation"] a'));
    }
}
