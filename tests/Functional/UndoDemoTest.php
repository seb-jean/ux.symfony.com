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

final class UndoDemoTest extends WebTestCase
{
    private const URL = '/demos/turbo/undo';
    private const STREAM = ['HTTP_ACCEPT' => 'text/vnd.turbo-stream.html, text/html, application/xhtml+xml'];

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();
    }

    public function testTurboReplacesASingleCard(): void
    {
        $crawler = $this->client->request('GET', self::URL);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Undo an Action');
        self::assertSelectorCount(6, '[id^="suggestion-"]');

        $crawler = $this->client->submit($crawler->filter('#suggestion-luna form')->form(), serverParameters: self::STREAM);

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('Content-Type', 'text/vnd.turbo-stream.html; charset=UTF-8');
        self::assertSame(['#suggestion-luna'], $crawler->filter('turbo-stream[action="replace"]')->extract(['targets']));
        self::assertStringContainsString('Luna is hidden.', $crawler->html());
        self::assertStringContainsString('action="'.self::URL.'/luna/show"', $crawler->html());
        self::assertStringContainsString('autofocus', $crawler->html());
    }

    public function testTheChoiceIsSavedAndCanBeUndone(): void
    {
        $this->client->followRedirects();

        $crawler = $this->client->submit($this->client->request('GET', self::URL)->filter('#suggestion-mochi form')->form());
        self::assertSame('Mochi is hidden.', $crawler->filter('#suggestion-mochi p')->text());
        self::assertSelectorCount(5, '[id^="suggestion-"] h2');

        $this->client->submit($crawler->filter('#suggestion-mochi form')->form());
        self::assertSelectorTextSame('#suggestion-mochi h2', 'Mochi');
    }

    public function testUnknownValuesAreNotFound(): void
    {
        $this->client->request('POST', self::URL.'/nobody/hide');
        self::assertResponseStatusCodeSame(404);

        $this->client->request('POST', self::URL.'/luna/delete');
        self::assertResponseStatusCodeSame(404);
    }
}
