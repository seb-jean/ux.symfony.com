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
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MultiStepFormDemoTest extends WebTestCase
{
    private const URL = '/demos/turbo/multi-step-form';

    private const ANSWERS = [
        'name' => 'Ada',
        'birthday' => '1990-12-10',
        'interests' => ['Hiking', 'Cooking', 'Music'],
        'bio' => 'Loves long walks and longer equations.',
    ];

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();
    }

    public function testTheAnswersBuildTheProfile(): void
    {
        $this->client->request('GET', self::URL);
        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('h1', 'Multi-step Form');
        $this->assertStep('What is your first name?', 1);

        $this->answer('name');
        $this->assertStep('When were you born?', 2);
        $this->answer('birthday');
        $this->assertStep('What do you like?', 3);
        $this->answer('interests');
        $this->assertStep('How would you introduce yourself?', 4);
        $this->answer('bio', button: 'finish');

        self::assertResponseRedirects(self::URL);
        $this->client->followRedirect();
        self::assertSelectorTextSame('#profile-form h2', 'Welcome, Ada!');
        self::assertSelectorCount(3, '#profile-form li');

        // The next visit starts from scratch
        $this->client->request('GET', self::URL);
        $this->assertStep('What is your first name?', 1);
        self::assertInputValueSame('profile_form[name]', '');
    }

    /**
     * @param string|list<string> $answer
     */
    #[TestWith(['name', '', 'This value should not be blank.'])]
    #[TestWith(['birthday', '2015-05-05', 'You must be 18 or older.'])]
    #[TestWith(['interests', ['Hiking', 'Music'], 'Pick at least 3 interests.'])]
    #[TestWith(['bio', 'Hello!', 'This value is too short. It should have 20 characters or more.'])]
    public function testAnInvalidAnswerStaysOnItsStep(string $step, string|array $answer, string $expectedError): void
    {
        foreach (array_keys(self::ANSWERS) as $position => $name) {
            if ($name === $step) {
                break;
            }
            $this->answer($name);
        }

        $this->answer($step, $answer, 'bio' === $step ? 'finish' : 'next');

        self::assertResponseIsUnprocessable();
        self::assertSelectorTextSame('#details li', $expectedError);
        self::assertSelectorTextContains('#profile-form', \sprintf('Step %d of 4', $position + 1));
    }

    public function testGoingBackKeepsAnUnfinishedAnswer(): void
    {
        $this->answer('name');
        $this->answer('birthday');
        $this->answer('interests');
        $this->answer('bio', 'Half a sent', 'previous');

        $this->assertStep('What do you like?', 3);
        self::assertSelectorCount(3, '#profile-form input[checked]');

        $this->answer('interests');
        self::assertSelectorTextSame('#profile_form_bio', 'Half a sent');
    }

    public function testAReloadKeepsTheStep(): void
    {
        $this->answer('name');
        $this->client->request('GET', self::URL);

        $this->assertStep('When were you born?', 2);
    }

    public function testOnlyAFrameRequestMovesTheFocus(): void
    {
        $this->client->request('GET', self::URL);
        self::assertSelectorNotExists('#profile-form [autofocus]');

        $this->client->request('GET', self::URL, server: ['HTTP_TURBO_FRAME' => 'profile-form']);
        self::assertSelectorExists('#profile_form_name[autofocus]');
    }

    /**
     * @param string|list<string>|null $answer
     */
    private function answer(string $step, string|array|null $answer = null, string $button = 'next'): void
    {
        $this->client->request('POST', self::URL, ['profile_form' => [$step => $answer ?? self::ANSWERS[$step], $button => '']]);
    }

    private function assertStep(string $expectedQuestion, int $expectedPosition): void
    {
        self::assertSelectorTextSame('#profile-form h2', $expectedQuestion);
        self::assertSelectorTextContains('#profile-form', \sprintf('Step %d of 4', $expectedPosition));
    }
}
