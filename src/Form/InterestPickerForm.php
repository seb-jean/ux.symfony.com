<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Form;

use App\Enum\Interest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Count;

/**
 * @extends AbstractType<array{interests: list<Interest>}>
 */
final class InterestPickerForm extends AbstractType
{
    public const MAX = 5;

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('interests', EnumType::class, [
            'class' => Interest::class,
            'choice_label' => static fn (Interest $interest): string => $interest->label(),
            'group_by' => static fn (Interest $interest): string => $interest->category(),
            'multiple' => true,
            'label' => 'What do you like?',
            'help' => \sprintf('Up to %d interests.', self::MAX),
            'constraints' => [new Count(max: self::MAX, maxMessage: 'Choose {{ limit }} interests at most.')],
            'autocomplete' => true,
            'tom_select_options' => [
                'maxItems' => self::MAX,
                'hideSelected' => true,
            ],
        ]);
    }
}
