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

final class Profile
{
    public string $currentStep = 'name';

    #[Assert\NotBlank(groups: ['name'])]
    #[Assert\Length(max: 30, groups: ['name'])]
    public ?string $name = null;

    #[Assert\NotBlank(groups: ['birthday'])]
    #[Assert\LessThanOrEqual(
        '-18 years',
        message: 'You must be 18 or older.',
        groups: ['birthday'],
    )]
    public ?\DateTimeImmutable $birthday = null;

    /**
     * @var list<string>
     */
    #[Assert\Count(
        min: 3,
        minMessage: 'Pick at least {{ limit }} interests.',
        groups: ['interests'],
    )]
    public array $interests = [];

    #[Assert\NotBlank(groups: ['bio'])]
    #[Assert\Length(min: 20, max: 200, groups: ['bio'])]
    public ?string $bio = null;
}
