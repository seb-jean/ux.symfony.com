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

enum Priority: string
{
    case Adventure = 'adventure';
    case Humor = 'humor';
    case Family = 'family';
    case Career = 'career';
    case Sport = 'sport';
    case Calm = 'calm';
}
