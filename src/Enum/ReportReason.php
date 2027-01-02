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

enum ReportReason: string
{
    case Fake = 'fake';
    case Rude = 'rude';
    case Spam = 'spam';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Fake => 'This is a fake profile',
            self::Rude => 'The messages are rude',
            self::Spam => 'They want to sell me something',
            self::Other => 'Something else',
        };
    }
}
