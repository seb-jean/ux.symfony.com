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

use App\Model\Buddy;
use App\Repository\BuddyRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveListener;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class SwipeMatches
{
    use DefaultActionTrait;

    /**
     * @var list<int>
     */
    #[LiveProp]
    public array $ids = [];

    public function __construct(
        private readonly BuddyRepository $buddies,
    ) {
    }

    #[LiveListener('match')]
    public function add(#[LiveArg] int $id): void
    {
        array_unshift($this->ids, $id);
    }

    /**
     * @return list<Buddy> The latest first
     */
    public function getMatches(): array
    {
        return array_map($this->buddies->find(...), $this->ids);
    }
}
