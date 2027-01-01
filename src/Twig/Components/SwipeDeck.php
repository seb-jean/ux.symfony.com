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
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class SwipeDeck
{
    public function __construct(
        private readonly BuddyRepository $buddies,
    ) {
    }

    /**
     * @return list<Buddy>
     */
    public function getBuddies(): array
    {
        return $this->buddies->findAll();
    }
}
