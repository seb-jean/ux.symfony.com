<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Repository;

use App\Model\Buddy;

final class BuddyRepository
{
    private const BUDDIES = [
        1 => ['Otto', 4, '🦦', 'Holds hands while napping. Looking for someone to float with.', true],
        2 => ['Luna', 7, '🦉', 'Up all night, every night. Excellent listener.', false],
        3 => ['Mochi', 5, '🐼', 'Shares everything except bamboo.', true],
        4 => ['Rex', 3, '🐕', 'Will fetch. Will not give it back.', true],
        5 => ['Misty', 6, '🐈', 'You may sit next to me. Do not touch the box.', false],
        6 => ['Moss', 82, '🐢', 'Never in a hurry. Already home.', false],
        7 => ['Nori', 9, '🦭', 'Professional beach napper. Claps at every joke.', true],
        8 => ['Felix', 4, '🦊', 'Says nothing about the missing snacks.', true],
    ];

    /**
     * @return list<Buddy>
     */
    public function findAll(): array
    {
        return array_map($this->find(...), array_keys(self::BUDDIES));
    }

    public function find(int $id): Buddy
    {
        return new Buddy($id, ...self::BUDDIES[$id] ?? throw new \OutOfBoundsException(\sprintf('There is no buddy "%d".', $id)));
    }
}
