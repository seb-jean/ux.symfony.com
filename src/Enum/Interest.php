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

enum Interest: string
{
    case Climbing = 'climbing';
    case Cycling = 'cycling';
    case Hiking = 'hiking';
    case Swimming = 'swimming';
    case Yoga = 'yoga';
    case Cinema = 'cinema';
    case Jazz = 'jazz';
    case Museums = 'museums';
    case Reading = 'reading';
    case Theater = 'theater';
    case BoardGames = 'board-games';
    case Cooking = 'cooking';
    case Gardening = 'gardening';
    case Pottery = 'pottery';
    case Puzzles = 'puzzles';

    public function label(): string
    {
        return ucfirst(str_replace('-', ' ', $this->value));
    }

    public function category(): string
    {
        return match ($this) {
            self::Climbing, self::Cycling, self::Hiking, self::Swimming, self::Yoga => 'Get moving',
            self::Cinema, self::Jazz, self::Museums, self::Reading, self::Theater => 'Culture',
            self::BoardGames, self::Cooking, self::Gardening, self::Pottery, self::Puzzles => 'At home',
        };
    }
}
