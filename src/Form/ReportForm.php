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

use App\Enum\ReportReason;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\When;

/**
 * @extends AbstractType<array{reason: ?ReportReason, details: ?string}>
 */
final class ReportForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('reason', EnumType::class, [
                'class' => ReportReason::class,
                'choice_label' => static fn (ReportReason $reason): string => $reason->label(),
                'expanded' => true,
                'label' => 'What is wrong?',
                'constraints' => [new NotNull(message: 'Choose a reason.')],
            ])
            ->add('details', TextareaType::class, [
                'required' => false,
                'label' => 'Tell us more',
                'constraints' => [
                    new Length(max: 500),
                    new When(
                        expression: 'this.getParent()["reason"].getData()?.value == "other"',
                        constraints: [new NotBlank(message: 'Tell us what is wrong.')],
                    ),
                ],
            ])
        ;
    }
}
