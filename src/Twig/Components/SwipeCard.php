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
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\ComponentToolsTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\LiveResponse;

#[AsLiveComponent]
final class SwipeCard
{
    use ComponentToolsTrait;
    use DefaultActionTrait;

    #[LiveProp]
    public int $id;

    public function __construct(
        private readonly BuddyRepository $buddies,
    ) {
    }

    public function getBuddy(): Buddy
    {
        return $this->buddies->find($this->id);
    }

    #[LiveAction]
    public function pass(): LiveResponse
    {
        return LiveResponse::remove();
    }

    #[LiveAction]
    public function like(): LiveResponse
    {
        if ($this->getBuddy()->likesYou) {
            $this->emit('match', ['id' => $this->id]);
        }

        return LiveResponse::remove();
    }
}
