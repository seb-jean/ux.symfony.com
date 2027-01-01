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

final class SwipeCardsDemoTest extends WebTestCase
{
    use InteractsWithLiveComponents;

    public function testOnlyTheFirstCardCanBeUsed(): void
    {
        $crawler = self::createClient()->request('GET', '/demos/live-component/swipe-cards');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Swipe Cards');

        $cards = $crawler->filter('.SwipeDeck > .SwipeCard');
        self::assertCount(8, $cards);
        self::assertNull($cards->first()->attr('inert'));
        self::assertCount(7, $crawler->filter('.SwipeDeck > .SwipeCard[inert]'));
        self::assertCount(8, $crawler->filter('button[aria-label^="Pass on "]'));
        self::assertCount(8, $crawler->filter('button[aria-label^="Like "]'));
    }

    #[TestWith([1, 'pass', false], 'pass on someone who likes you')]
    #[TestWith([1, 'like', true], 'like someone who likes you')]
    #[TestWith([2, 'like', false], 'like someone who does not')]
    public function testEachAnswerRemovesTheCard(int $id, string $answer, bool $isMatch): void
    {
        $card = $this->createLiveComponent('SwipeCard', ['id' => $id])->call($answer);

        self::assertSame('1', $card->response()->headers->get('X-Live-Remove'));
        if ($isMatch) {
            $this->assertComponentEmitEvent($card, 'match')->withData(['id' => $id]);
        } else {
            $this->assertComponentNotEmitEvent($card, 'match');
        }
    }

    public function testTheLatestMatchComesFirst(): void
    {
        $matches = $this->createLiveComponent('SwipeMatches');
        self::assertCount(0, $matches->render()->crawler()->filter('li'));

        $crawler = $matches->emit('match', ['id' => 1])->emit('match', ['id' => 3])->render()->crawler();

        self::assertSame(['match-3', 'match-1'], $crawler->filter('li')->extract(['id']));
        self::assertSame('Mochi likes you too!', $crawler->filter('[role="status"]')->text());
    }
}
