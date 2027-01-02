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

use App\Enum\DateSpot;
use Symfony\UX\CalendarLink\CalendarEvent;
use Symfony\UX\CalendarLink\CalendarReminder;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\Map\Icon\Icon;
use Symfony\UX\Map\InfoWindow;
use Symfony\UX\Map\Map;
use Symfony\UX\Map\Marker;

#[AsLiveComponent]
final class DatePlanner
{
    use DefaultActionTrait;

    private const MARKER = <<<'SVG'
        <svg width="24" height="24" overflow="visible" aria-hidden="true">
            <circle cx="12" cy="12" r="%d" fill="%s" stroke="#6A2DBA" stroke-width="2"/>
            <text x="12" y="13" font-size="20" text-anchor="middle" dominant-baseline="central">%s</text>
        </svg>
        SVG;

    #[LiveProp(writable: true)]
    public DateSpot $spot = DateSpot::Garden;

    #[LiveProp(writable: true)]
    public string $start;

    public function __construct()
    {
        $this->start = new \DateTimeImmutable('saturday next week 15:00')->format('Y-m-d\TH:i');
    }

    public function getEvent(): ?CalendarEvent
    {
        // The field sends "2027-02-14T15:00", without a time zone: it is the time in Paris
        $start = \DateTimeImmutable::createFromFormat('Y-m-d\TH:i|', $this->start, $this->spot->timezone());

        if (!$start || $start < new \DateTimeImmutable()) {
            return null;
        }

        return new CalendarEvent(
            title: 'Luna & Otto: '.lcfirst($this->spot->activity()),
            start: $start,
            end: $start->modify('+90 minutes'),
            description: 'Luna wears a green scarf.',
            location: $this->spot->address(),
            reminders: [CalendarReminder::before(hours: 2, description: 'Time to get ready!')],
        );
    }

    public function getMap(): Map
    {
        $map = new Map()->center($this->spot->point())->zoom(15);

        foreach (DateSpot::cases() as $spot) {
            $map->addMarker(new Marker(
                position: $spot->point(),
                title: $spot->activity(),
                infoWindow: new InfoWindow(htmlspecialchars($spot->address())),
                icon: Icon::svg(\sprintf(self::MARKER, $spot === $this->spot ? 24 : 18, $spot === $this->spot ? '#e9d8fd' : '#fff', $spot->emoji())),
            ));
        }

        return $map;
    }
}
