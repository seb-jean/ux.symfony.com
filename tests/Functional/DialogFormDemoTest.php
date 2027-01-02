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

final class DialogFormDemoTest extends WebTestCase
{
    private const URL = '/demos/turbo/dialog-form';

    public function testTheFormIsNotInThePage(): void
    {
        self::createClient()->request('GET', self::URL);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Form in a Dialog');
        self::assertSelectorExists('dialog turbo-frame#report[loading="lazy"][src="'.self::URL.'/report"]');
        self::assertSelectorNotExists('dialog form');
    }

    /**
     * @param array<string, string> $values
     */
    #[TestWith([[], 'Choose a reason.'])]
    #[TestWith([['report_form[reason]' => 'other'], 'Tell us what is wrong.'])]
    public function testErrorsStayInTheFrame(array $values, string $error): void
    {
        $client = self::createClient();
        $client->request('GET', self::URL.'/report');
        $client->submitForm('Send the report', $values);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('turbo-frame#report', $error);
    }

    #[TestWith(['fake', ''])]
    #[TestWith(['other', 'He ate my sandwich.'])]
    public function testAValidReportIsSent(string $reason, string $details): void
    {
        $client = self::createClient();
        $client->request('GET', self::URL.'/report');
        $client->submitForm('Send the report', ['report_form[reason]' => $reason, 'report_form[details]' => $details]);

        self::assertResponseRedirects(self::URL.'/sent', 303);
        $client->followRedirect();
        self::assertSelectorTextContains('turbo-frame#report [role="status"]', 'Thank you.');
    }
}
