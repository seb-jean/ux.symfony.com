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

use App\Model\Neighbor;
use Symfony\UX\Map\Distance\DistanceCalculator;
use Symfony\UX\Map\Distance\DistanceUnit;
use Symfony\UX\Map\Point;

final class NeighborRepository
{
    private const ACTIVITIES = [
        'ball-games' => 'Ball games',
        'climbing' => 'Climbing',
        'naps' => 'Naps',
        'night-walks' => 'Night walks',
        'snacks' => 'Snacks',
        'swimming' => 'Swimming',
    ];

    private const NEIGHBORS = [
        ['Otto', '🦦', 48.8574, 2.3403, ['swimming', 'naps']],
        ['Misty', '🐈', 48.8462, 2.3371, ['naps', 'climbing', 'night-walks']],
        ['Moss', '🐢', 48.8440, 2.3597, ['naps', 'swimming']],
        ['Pearl', '🦢', 48.8710, 2.3672, ['swimming', 'snacks']],
        ['Rex', '🐕', 48.8556, 2.2986, ['ball-games', 'snacks']],
        ['Luna', '🦉', 48.8614, 2.3933, ['night-walks']],
        ['Basil', '🦔', 48.8222, 2.3380, ['night-walks', 'snacks']],
        ['Pip', '🐿️', 48.8809, 2.3828, ['climbing', 'snacks']],
        ['Hazel', '🐇', 48.8797, 2.3090, ['snacks', 'naps']],
        ['Nori', '🦭', 48.8355, 2.3825, ['swimming', 'ball-games']],
        ['Ziggy', '🦎', 48.8316, 2.3001, ['climbing', 'naps']],
        ['Mochi', '🐼', 48.8938, 2.3903, ['snacks', 'naps']],
        ['Gus', '🦆', 48.8410, 2.2745, ['swimming', 'snacks']],
        ['Bandit', '🦝', 48.8330, 2.4330, ['night-walks', 'snacks', 'climbing']],
        ['Felix', '🦊', 48.8625, 2.2490, ['night-walks', 'ball-games']],
        ['Frida', '🐸', 48.8240, 2.2560, ['swimming', 'night-walks']],
        ['Koa', '🐨', 48.8620, 2.4620, ['naps', 'climbing']],
        ['Willow', '🦌', 48.8390, 2.2080, ['night-walks', 'snacks']],
        ['Sid', '🦥', 48.7720, 2.3001, ['naps', 'climbing']],
        ['Bruno', '🐻', 48.9420, 2.4030, ['swimming', 'snacks', 'naps']],
        ['Hugo', '🐗', 48.7950, 2.2201, ['snacks', 'night-walks']],
        ['Pablo', '🦜', 48.9060, 2.4710, ['climbing', 'ball-games']],
    ];

    private readonly DistanceCalculator $calculator;

    public function __construct()
    {
        $this->calculator = new DistanceCalculator(unit: DistanceUnit::Kilometer);
    }

    /**
     * @return array<string, string>
     */
    public function getActivities(): array
    {
        return self::ACTIVITIES;
    }

    /**
     * @param int          $distance   In kilometers
     * @param list<string> $activities Keeps the neighbors who like at least one of them
     *
     * @return list<Neighbor> The nearest first
     */
    public function findNearby(Point $center, int $distance, array $activities = []): array
    {
        $neighbors = [];
        foreach (self::NEIGHBORS as [$name, $emoji, $lat, $lng, $likes]) {
            // The exact position stays here: round it first, then measure
            $area = new Point(round($lat, 2), round($lng, 2));
            $away = $this->calculator->calculateDistance($center, $area);
            $neighbor = new Neighbor($name, $emoji, $area, $likes, $away);

            if ($away <= $distance && $neighbor->isUpFor($activities)) {
                $neighbors[] = $neighbor;
            }
        }

        usort($neighbors, static fn (Neighbor $a, Neighbor $b): int => $a->distance <=> $b->distance);

        return $neighbors;
    }
}
