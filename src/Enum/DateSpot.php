<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Enum;

use Symfony\UX\Map\Point;

enum DateSpot: string
{
    case Garden = 'garden';
    case Museum = 'museum';
    case Canal = 'canal';
    case Park = 'park';

    public function activity(): string
    {
        return match ($this) {
            self::Garden => 'A coffee in the garden',
            self::Museum => 'A visit to the museum',
            self::Canal => 'A walk along the canal',
            self::Park => 'A picnic in the park',
        };
    }

    public function emoji(): string
    {
        return match ($this) {
            self::Garden => '☕️',
            self::Museum => '🖼️',
            self::Canal => '🚶',
            self::Park => '🧺',
        };
    }

    public function address(): string
    {
        return match ($this) {
            self::Garden => 'Jardin du Luxembourg, 75006 Paris',
            self::Museum => 'Musée d’Orsay, 75007 Paris',
            self::Canal => 'Canal Saint-Martin, 75010 Paris',
            self::Park => 'Parc des Buttes-Chaumont, 75019 Paris',
        };
    }

    public function point(): Point
    {
        return match ($this) {
            self::Garden => new Point(48.8467, 2.3363),
            self::Museum => new Point(48.8600, 2.3266),
            self::Canal => new Point(48.8723, 2.3637),
            self::Park => new Point(48.8803, 2.3828),
        };
    }

    public function timezone(): \DateTimeZone
    {
        return new \DateTimeZone('Europe/Paris');
    }
}
