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

use Symfony\Component\Validator\Constraints as Assert;

final class ProfileDraft
{
    public const ABOUT_LENGTH = 120;

    #[Assert\NotBlank(message: 'What is your name?')]
    #[Assert\Length(max: 30)]
    public string $name = 'Otto';

    #[Assert\Length(max: self::ABOUT_LENGTH)]
    public string $about = 'Otter, swimmer, and very good at holding hands.';

    #[Assert\Length(max: 30)]
    public string $city = 'Lyon';

    #[Assert\Length(max: 30)]
    public string $job = 'Lifeguard';

    #[Assert\Length(max: 30)]
    public string $phone = '555-0142';
}
