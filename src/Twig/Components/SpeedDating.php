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

use App\Enum\SpeedDater;
use Symfony\Component\Clock\ClockInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class SpeedDating
{
    use DefaultActionTrait;

    public const SECONDS = 30;

    #[LiveProp]
    public int $round = 0;

    #[LiveProp]
    public ?\DateTimeImmutable $endsAt = null;

    /** @var list<string> */
    #[LiveProp]
    public array $liked = [];

    public function __construct(
        private readonly ClockInterface $clock,
    ) {
    }

    public function getPartner(): ?SpeedDater
    {
        return SpeedDater::cases()[$this->round] ?? null;
    }

    public function getSecondsLeft(): int
    {
        return $this->endsAt ? max(0, $this->endsAt->getTimestamp() - $this->clock->now()->getTimestamp()) : 0;
    }

    public function getQuestion(): string
    {
        $questions = $this->getPartner()?->questions() ?? [''];
        $elapsed = min(self::SECONDS - $this->getSecondsLeft(), self::SECONDS - 1);

        return $questions[intdiv($elapsed * \count($questions), self::SECONDS)];
    }

    #[LiveAction]
    public function start(): void
    {
        if ($this->getPartner()) {
            $this->endsAt ??= $this->clock->now()->modify(\sprintf('+%d seconds', self::SECONDS));
        }
    }

    #[LiveAction]
    public function answer(#[LiveArg] bool $like): void
    {
        $partner = $this->getPartner();
        if (!$partner || !$this->endsAt) {
            return;
        }

        if ($like) {
            $this->liked[] = $partner->name;
        }

        ++$this->round;
        $this->endsAt = null;
    }

    #[LiveAction]
    public function restart(): void
    {
        $this->round = 0;
        $this->liked = [];
        $this->endsAt = null;
    }
}
