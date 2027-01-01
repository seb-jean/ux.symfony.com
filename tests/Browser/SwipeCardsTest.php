<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Tests\Browser;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Group;
use Playwright\Testing\PlaywrightTestCase;

#[Group('e2e')]
#[CoversNothing]
final class SwipeCardsTest extends PlaywrightTestCase
{
    private string $baseUrl;

    protected function setUp(): void
    {
        $baseUrl = $_SERVER['PLAYWRIGHT_BASE_URL'] ?? getenv('PLAYWRIGHT_BASE_URL');
        if (!\is_string($baseUrl) || '' === $baseUrl) {
            self::markTestSkipped('Set PLAYWRIGHT_BASE_URL to run browser tests.');
        }

        $this->baseUrl = rtrim($baseUrl, '/');
        parent::setUp();

        // The swipe controller is lazy: it answers once the network is quiet
        $this->page->goto($this->baseUrl.'/demos/live-component/swipe-cards', ['waitUntil' => 'networkidle']);
    }

    protected function tearDown(): void
    {
        if (isset($this->context)) {
            parent::tearDown();
        }
    }

    public function testAFullSwipeAnswersForTheCard(): void
    {
        $this->swipe(150);
        $this->expect($this->page->locator('.SwipeCard'))->toHaveCount(7);
        $this->expect($this->page->locator('#match-1'))->toContainText('Otto');

        $this->swipe(-150);
        $this->expect($this->page->locator('.SwipeCard'))->toHaveCount(6);
        $this->expect($this->page->locator('[id^="match-"]'))->toHaveCount(1);
    }

    public function testAShortSwipeBringsTheCardBack(): void
    {
        $this->swipe(40);

        $this->expect($this->page->locator('.SwipeCard')->first())->toHaveCSS('translate', '0px');
        $this->expect($this->page->locator('.SwipeCard'))->toHaveCount(8);
    }

    public function testTheFocusMovesToTheNextCard(): void
    {
        $this->page->getByRole('button', ['name' => 'Like Otto'])->press('Enter');

        $this->expect($this->page->locator('.SwipeCard'))->toHaveCount(7);
        $this->expect($this->page->getByRole('button', ['name' => 'Like Luna']))->toBeFocused();
    }

    private function swipe(int $distance): void
    {
        $card = $this->page->locator('.SwipeCard')->first();
        $card->scrollIntoViewIfNeeded();
        $box = $card->boundingBox();
        $x = $box['x'] + $box['width'] / 2;
        $y = $box['y'] + 60;

        $mouse = $this->page->mouse();
        $mouse->move($x, $y);
        $mouse->down();
        $mouse->move($x + $distance, $y, ['steps' => 5]);
        $mouse->up();
    }
}
