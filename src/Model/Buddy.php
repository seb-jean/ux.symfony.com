<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Model;

final readonly class Buddy
{
    public function __construct(
        public int $id,
        public string $name,
        public int $age,
        public string $emoji,
        public string $bio,
        public bool $likesYou,
    ) {
    }
}
