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

use App\Enum\Interest;
use App\Model\Profile;

final class ProfileRepository
{
    /**
     * @param list<Interest> $interests
     *
     * @return list<Profile> The profiles that share an interest, the closest ones first
     */
    public function findClosest(array $interests): array
    {
        $profiles = array_filter($this->findAll(), static fn (Profile $profile): bool => [] !== $profile->shared($interests));
        usort($profiles, static fn (Profile $a, Profile $b): int => \count($b->shared($interests)) <=> \count($a->shared($interests)));

        return $profiles;
    }

    /**
     * @return list<Profile>
     */
    private function findAll(): array
    {
        return [
            new Profile('Otto', '🦦', [Interest::Swimming, Interest::Cooking, Interest::Jazz, Interest::BoardGames]),
            new Profile('Luna', '🦉', [Interest::Reading, Interest::Museums, Interest::Jazz, Interest::Puzzles]),
            new Profile('Mochi', '🐼', [Interest::Cooking, Interest::Yoga, Interest::Gardening, Interest::Cinema]),
            new Profile('Rex', '🐕', [Interest::Hiking, Interest::Swimming, Interest::Cycling, Interest::Cinema]),
            new Profile('Pixel', '🦊', [Interest::Climbing, Interest::BoardGames, Interest::Theater, Interest::Hiking]),
            new Profile('Hazel', '🦔', [Interest::Gardening, Interest::Pottery, Interest::Reading, Interest::Cooking]),
        ];
    }
}
