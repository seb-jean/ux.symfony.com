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

use Symfony\UX\Map\Point;

final readonly class Neighbor
{
    /**
     * @param list<string> $activities
     * @param float        $distance   In kilometers
     */
    public function __construct(
        public string $name,
        public string $emoji,
        public Point $area,
        public array $activities,
        public float $distance,
    ) {
    }

    /**
     * @param list<string> $activities
     */
    public function isUpFor(array $activities): bool
    {
        return [] === $activities || array_any($this->activities, static fn (string $activity): bool => \in_array($activity, $activities, true));
    }
}
