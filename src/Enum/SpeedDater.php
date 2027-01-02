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

enum SpeedDater: string
{
    case Luna = 'luna';
    case Mochi = 'mochi';
    case Rex = 'rex';

    public function emoji(): string
    {
        return match ($this) {
            self::Luna => '🦉',
            self::Mochi => '🐼',
            self::Rex => '🐕',
        };
    }

    /**
     * @return non-empty-list<string>
     */
    public function questions(): array
    {
        return match ($this) {
            self::Luna => ['Which book do you read again and again?', 'What keeps you awake at night?', 'Morning coffee or midnight tea?'],
            self::Mochi => ['What did you cook last?', 'Which meal reminds you of home?', 'Do you share your dessert?'],
            self::Rex => ['Where did you run to last weekend?', 'Beach or forest?', 'What makes you wag your tail?'],
        };
    }
}
