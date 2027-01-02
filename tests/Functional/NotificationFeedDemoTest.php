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
use Symfony\Contracts\Translation\TranslatorInterface;

final class NotificationFeedDemoTest extends WebTestCase
{
    public function testTheFirstSentencesComeFromTheServer(): void
    {
        $crawler = self::createClient()->request('GET', '/demos/translator/notification-feed');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Live Notifications in Two Languages');
        self::assertSame(
            ['Luna likes your profile', 'Mochi sent you a message', 'Rex is 1.5 km away'],
            $crawler->filter('[data-message]')->each(static fn (Crawler $notification): string => $notification->text()),
        );
    }

    #[TestWith(['en', 1, 'Luna likes your profile'])]
    #[TestWith(['en', 2, 'Luna and one other person like your profile'])]
    #[TestWith(['en', 3, 'Luna and 2 other people like your profile'])]
    #[TestWith(['fr', 1, 'Luna aime votre profil'])]
    #[TestWith(['fr', 2, 'Luna et une autre personne aiment votre profil'])]
    #[TestWith(['fr', 3, 'Luna et 2 autres personnes aiment votre profil'])]
    public function testThePluralFollowsTheNumberOfLikes(string $locale, int $count, string $expected): void
    {
        $translator = self::getContainer()->get(TranslatorInterface::class);

        self::assertSame($expected, $translator->trans('notification_likes', ['name' => 'Luna', 'count' => $count], locale: $locale));
    }
}
