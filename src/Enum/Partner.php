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

enum Partner: string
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
     * How much each priority matters to this person, from 1 to 5.
     */
    public function rate(Priority $priority): int
    {
        return match ($this) {
            self::Luna => match ($priority) {
                Priority::Adventure, Priority::Sport => 2,
                Priority::Humor, Priority::Career => 4,
                Priority::Family => 3,
                Priority::Calm => 5,
            },
            self::Mochi => match ($priority) {
                Priority::Adventure, Priority::Career => 1,
                Priority::Humor, Priority::Calm => 4,
                Priority::Family => 5,
                Priority::Sport => 2,
            },
            self::Rex => match ($priority) {
                Priority::Adventure, Priority::Sport => 5,
                Priority::Humor, Priority::Family => 4,
                Priority::Career => 2,
                Priority::Calm => 1,
            },
        };
    }
}
