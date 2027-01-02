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

use App\Enum\Interest;
use App\Form\InterestPickerForm;
use App\Model\Profile;
use App\Repository\ProfileRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\ComponentWithFormTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class InterestPicker extends AbstractController
{
    use ComponentWithFormTrait;
    use DefaultActionTrait;

    public function __construct(
        private readonly ProfileRepository $profiles,
    ) {
    }

    /**
     * @return list<Interest>
     */
    public function getInterests(): array
    {
        return $this->getForm()->getData()['interests'];
    }

    /**
     * @return list<Profile>
     */
    public function getProfiles(): array
    {
        return $this->profiles->findClosest($this->getInterests());
    }

    /**
     * @return FormInterface<array{interests: list<Interest>}>
     */
    protected function instantiateForm(): FormInterface
    {
        return $this->createForm(InterestPickerForm::class, [
            'interests' => [Interest::Swimming, Interest::Jazz],
        ]);
    }
}
