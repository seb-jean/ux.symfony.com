<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Twig\Components;

use App\Enum\Audience;
use App\Model\ProfileDraft;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\ValidatableComponentTrait;

#[AsLiveComponent]
final class ProfilePreview
{
    use DefaultActionTrait;
    use ValidatableComponentTrait;

    #[LiveProp(writable: ['name', 'about', 'city', 'job', 'phone'])]
    #[Assert\Valid]
    public ProfileDraft $draft;

    #[LiveProp(writable: true)]
    public Audience $cityFor = Audience::Everyone;

    #[LiveProp(writable: true)]
    public Audience $jobFor = Audience::Matches;

    #[LiveProp(writable: true)]
    public Audience $phoneFor = Audience::Nobody;

    #[LiveProp(writable: true)]
    public Audience $viewer = Audience::Everyone;

    public function __construct()
    {
        $this->draft = new ProfileDraft();
    }

    /**
     * @return array<string, string> Only what the viewer may read
     */
    public function getDetails(): array
    {
        return array_filter([
            'City' => $this->cityFor->includes($this->viewer) ? $this->draft->city : '',
            'Job' => $this->jobFor->includes($this->viewer) ? $this->draft->job : '',
            'Phone' => $this->phoneFor->includes($this->viewer) ? $this->draft->phone : '',
        ], static fn (string $detail): bool => '' !== $detail);
    }
}
