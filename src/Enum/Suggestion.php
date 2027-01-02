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

enum Suggestion: string
{
    case Luna = 'luna';
    case Mochi = 'mochi';
    case Rex = 'rex';
    case Pixel = 'pixel';
    case Hazel = 'hazel';
    case Pip = 'pip';

    public function emoji(): string
    {
        return match ($this) {
            self::Luna => '🦉',
            self::Mochi => '🐼',
            self::Rex => '🐕',
            self::Pixel => '🦊',
            self::Hazel => '🦔',
            self::Pip => '🐧',
        };
    }

    public function about(): string
    {
        return match ($this) {
            self::Luna => 'Reads until 3 AM, every night.',
            self::Mochi => 'Cooks for eight, eats for eight.',
            self::Rex => 'Runs first, asks where later.',
            self::Pixel => 'Knows every shortcut in town.',
            self::Hazel => 'Shy at first. Great listener.',
            self::Pip => 'Swims in January, and likes it.',
        };
    }
}
