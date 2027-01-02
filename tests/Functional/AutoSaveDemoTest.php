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

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;
use Symfony\UX\LiveComponent\Test\TestLiveComponent;

final class AutoSaveDemoTest extends WebTestCase
{
    use InteractsWithLiveComponents;

    private const URL = '/demos/live-component/auto-save';

    protected function setUp(): void
    {
        self::ensureKernelShutdown();
    }

    public function testThePageStartsWithTheDefaultSettings(): void
    {
        $crawler = self::createClient()->request('GET', self::URL);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Auto-Saved Settings');
        self::assertSame(['showAge', 'showDistance'], $crawler->filter('input[role="switch"][checked]')->extract(['data-model']));
        self::assertSelectorTextNotContains('[role="status"]', 'Saved');
    }

    public function testAChangeIsSaved(): void
    {
        $client = self::createClient();
        $settings = $this->settings($client)->set('readReceipts', true)->set('paused', true);

        $crawler = $settings->render()->crawler();
        self::assertStringContainsString('Saved', $crawler->filter('[role="status"]')->text());
        self::assertSame(['showAge', 'showDistance'], $crawler->filter('input[disabled]')->extract(['data-model']));

        $crawler = $client->request('GET', self::URL);
        self::assertSame(['paused', 'showAge', 'showDistance', 'readReceipts'], $crawler->filter('input[role="switch"][checked]')->extract(['data-model']));
    }

    public function testTheDefaultSettingsComeBack(): void
    {
        $client = self::createClient();
        $this->settings($client)->set('showAge', false)->call('reset');

        $crawler = $client->request('GET', self::URL);
        self::assertSame(['showAge', 'showDistance'], $crawler->filter('input[role="switch"][checked]')->extract(['data-model']));
    }

    private function settings(KernelBrowser $client): TestLiveComponent
    {
        // The component reads the session when it is created
        $request = new Request();
        $request->setSession(new Session(new MockArraySessionStorage()));
        self::getContainer()->get('request_stack')->push($request);

        return $this->createLiveComponent('AutoSaveSettings', client: $client);
    }
}
