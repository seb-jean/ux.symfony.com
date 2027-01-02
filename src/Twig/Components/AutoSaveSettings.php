<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Twig\Components;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\TwigComponent\Attribute\PreMount;

#[AsLiveComponent]
final class AutoSaveSettings
{
    use DefaultActionTrait;

    private const SESSION_KEY = 'auto_save_demo.settings';
    private const DEFAULTS = ['paused' => false, 'showAge' => true, 'showDistance' => true, 'readReceipts' => false];

    #[LiveProp(writable: true, onUpdated: 'save')]
    public bool $paused;

    #[LiveProp(writable: true, onUpdated: 'save')]
    public bool $showAge;

    #[LiveProp(writable: true, onUpdated: 'save')]
    public bool $showDistance;

    #[LiveProp(writable: true, onUpdated: 'save')]
    public bool $readReceipts;

    public bool $saved = false;

    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    #[PreMount]
    public function load(array $data): array
    {
        return $data + $this->requestStack->getSession()->get(self::SESSION_KEY, self::DEFAULTS);
    }

    public function save(): void
    {
        // In your app, save them in the database
        $this->requestStack->getSession()->set(self::SESSION_KEY, [
            'paused' => $this->paused,
            'showAge' => $this->showAge,
            'showDistance' => $this->showDistance,
            'readReceipts' => $this->readReceipts,
        ]);
        $this->saved = true;
    }

    #[LiveAction]
    public function reset(): void
    {
        foreach (self::DEFAULTS as $setting => $value) {
            $this->$setting = $value;
        }

        $this->save();
    }
}
