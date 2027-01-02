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

enum Audience: string
{
    case Everyone = 'everyone';
    case Matches = 'matches';
    case Nobody = 'nobody';

    public function label(): string
    {
        return match ($this) {
            self::Everyone => 'Everyone',
            self::Matches => 'My matches',
            self::Nobody => 'Only me',
        };
    }

    public function includes(self $viewer): bool
    {
        return match ($this) {
            self::Everyone => true,
            self::Matches => self::Matches === $viewer,
            self::Nobody => false,
        };
    }
}
