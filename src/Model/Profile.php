<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Model;

use App\Enum\Interest;

final readonly class Profile
{
    /**
     * @param list<Interest> $interests
     */
    public function __construct(
        public string $name,
        public string $emoji,
        public array $interests,
    ) {
    }

    /**
     * @param list<Interest> $interests
     *
     * @return list<Interest>
     */
    public function shared(array $interests): array
    {
        return array_values(array_filter($this->interests, static fn (Interest $interest): bool => \in_array($interest, $interests, true)));
    }
}
