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

final class ProfilePreviewDemoTest extends WebTestCase
{
    use InteractsWithLiveComponents;

    public function testAVisitorSeesThePublicDetails(): void
    {
        $crawler = self::createClient()->request('GET', '/demos/live-component/profile-preview');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Preview as Someone Else');
        self::assertSelectorTextSame('article h3', 'Otto');
        self::assertSame(['Lyon'], $this->details($crawler));
    }

    /**
     * @param list<string> $expected
     */
    #[TestWith(['everyone', ['555-0142']])]
    #[TestWith(['matches', ['Lyon', '555-0142']])]
    #[TestWith(['nobody', ['555-0142']], 'a value that the page does not offer')]
    public function testEachDetailHasItsAudience(string $viewer, array $expected): void
    {
        $preview = $this->createLiveComponent('ProfilePreview')
            ->set('cityFor', 'matches')
            ->set('jobFor', 'nobody')
            ->set('phoneFor', 'everyone')
            ->set('viewer', $viewer);

        self::assertSame($expected, $this->details($preview->render()->crawler()));
    }

    public function testErrorsAppearOnTheChangedField(): void
    {
        // In the page, the browser fills "validatedFields"
        $preview = $this->createLiveComponent('ProfilePreview')
            ->set('draft.name', '')
            ->set('draft.about', str_repeat('a', 121))
            ->set('validatedFields', ['draft.about']);
        $html = (string) $preview->render();

        self::assertStringContainsString('121/120', $html);
        self::assertStringContainsString('120 characters or less', $html);
        self::assertStringNotContainsString('What is your name?', $html);
    }

    /**
     * @return list<string>
     */
    private function details(Crawler $crawler): array
    {
        return $crawler->filter('article dd')->each(static fn (Crawler $detail): string => $detail->text());
    }
}
