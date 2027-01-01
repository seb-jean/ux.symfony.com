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
final class MultiStepFormTest extends PlaywrightTestCase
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
    }

    protected function tearDown(): void
    {
        if (isset($this->context)) {
            parent::tearDown();
        }
    }

    public function testTheEnterKeyLeadsToTheNextField(): void
    {
        $this->page->goto($this->baseUrl.'/demos/turbo/multi-step-form', ['waitUntil' => 'networkidle']);
        $this->page->evaluate('() => { window.samePage = true; }');

        $name = $this->page->locator('#profile_form_name');
        $name->fill('Ada');
        $name->press('Enter');

        $birthday = $this->page->locator('#profile_form_birthday');
        $this->expect($birthday)->toBeFocused();
        $birthday->fill('2015-05-05');
        $birthday->press('Enter');

        $this->expect($this->page->locator('#details'))->toContainText('You must be 18 or older.');
        $this->expect($birthday)->toBeFocused();
        $birthday->fill('1990-12-10');
        $birthday->press('Enter');

        $this->expect($this->page->locator('#profile_form_interests_0'))->toBeFocused();
        self::assertTrue($this->page->evaluate('() => window.samePage'), 'The page was reloaded.');
    }
}
