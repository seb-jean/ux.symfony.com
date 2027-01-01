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

use App\Model\Neighbor;
use App\Repository\NeighborRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\Map\Circle;
use Symfony\UX\Map\Icon\Icon;
use Symfony\UX\Map\InfoWindow;
use Symfony\UX\Map\Map;
use Symfony\UX\Map\Marker;
use Symfony\UX\Map\Point;

#[AsLiveComponent]
final class NearbySearch
{
    use DefaultActionTrait;

    public const MAX_DISTANCE = 15;

    private const MARKER = <<<'SVG'
        <svg width="24" height="24" overflow="visible" aria-hidden="true">
            <circle cx="12" cy="12" r="18" fill="#fff" stroke="#6A2DBA" stroke-width="2"/>
            <text x="12" y="13" font-size="20" text-anchor="middle" dominant-baseline="central">%s</text>
        </svg>
        SVG;

    #[LiveProp(writable: true, url: true)]
    public int $distance = 4 {
        set => max(1, min($value, self::MAX_DISTANCE));
    }

    /**
     * @var list<string>
     */
    #[LiveProp(writable: true, url: true)]
    public array $activities = [];

    /**
     * @var list<Neighbor>|null
     */
    private ?array $results = null;

    public function __construct(
        private readonly NeighborRepository $neighbors,
    ) {
    }

    /**
     * @return list<Neighbor>
     */
    public function getNeighbors(): array
    {
        return $this->results ??= $this->neighbors->findNearby($this->getCenter(), $this->distance, $this->activities);
    }

    public function getMap(): Map
    {
        $center = $this->getCenter();
        $map = new Map()
            ->center($center)
            // Twice the distance, one zoom level less
            ->zoom(floor(14.35 - log($this->distance, 2)))
            ->addMarker(new Marker($center, 'You are here'))
            ->addCircle(new Circle($center, $this->distance * 1000));

        foreach ($this->getNeighbors() as $neighbor) {
            $map->addMarker(new Marker(
                position: $neighbor->area,
                title: $neighbor->name,
                infoWindow: new InfoWindow(htmlspecialchars($neighbor->name)),
                icon: Icon::svg(\sprintf(self::MARKER, $neighbor->emoji)),
            ));
        }

        return $map;
    }

    /**
     * @return array<string, string>
     */
    public function getChoices(): array
    {
        return $this->neighbors->getActivities();
    }

    private function getCenter(): Point
    {
        return new Point(48.8566, 2.3522);
    }
}
