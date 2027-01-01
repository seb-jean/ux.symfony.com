<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Tests\Unit\Repository;

use App\Model\Neighbor;
use App\Repository\NeighborRepository;
use PHPUnit\Framework\TestCase;
use Symfony\UX\Map\Point;

final class NeighborRepositoryTest extends TestCase
{
    public function testItFindsTheNearestFirst(): void
    {
        $neighbors = $this->findNearby(5);
        $distances = array_column($neighbors, 'distance');
        $sorted = $distances;
        sort($sorted);

        self::assertCount(12, $neighbors);
        self::assertSame('Otto', $neighbors[0]->name);
        self::assertSame($sorted, $distances);
        self::assertLessThanOrEqual(5, max($distances));
    }

    public function testItKeepsTheNeighborsWhoLikeAtLeastOneActivity(): void
    {
        $neighbors = $this->findNearby(4, ['ball-games', 'night-walks']);

        self::assertSame(['Misty', 'Nori', 'Luna', 'Rex'], array_column($neighbors, 'name'));
    }

    public function testUnknownActivitiesMatchNobody(): void
    {
        self::assertSame([], $this->findNearby(15, ['taxes']));
    }

    public function testEveryNeighborIsReachableAndHasItsOwnArea(): void
    {
        $areas = array_map(
            static fn (Neighbor $neighbor): string => $neighbor->area->latitude.','.$neighbor->area->longitude,
            $this->findNearby(15),
        );

        self::assertCount(22, $areas);
        self::assertSame(array_unique($areas), $areas, 'Two markers on the same area hide each other.');
    }

    public function testThePositionIsRoundedAndTheDistanceIsMeasuredFromIt(): void
    {
        // The exact position of Otto is 48.8574, 2.3403
        $otto = $this->findNearby(1)[0];

        self::assertSame([48.86, 2.34], [$otto->area->latitude, $otto->area->longitude]);
        self::assertEqualsWithDelta(0, new NeighborRepository()->findNearby($otto->area, 1)[0]->distance, .001);
    }

    /**
     * @param list<string> $activities
     *
     * @return list<Neighbor>
     */
    private function findNearby(int $distance, array $activities = []): array
    {
        return new NeighborRepository()->findNearby(new Point(48.8566, 2.3522), $distance, $activities);
    }
}
