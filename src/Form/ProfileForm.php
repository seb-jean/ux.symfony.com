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

use App\Model\Profile;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Flow\AbstractFlowType;
use Symfony\Component\Form\Flow\FormFlowBuilderInterface;
use Symfony\Component\Form\Flow\Type\FinishFlowType;
use Symfony\Component\Form\Flow\Type\NextFlowType;
use Symfony\Component\Form\Flow\Type\PreviousFlowType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProfileForm extends AbstractFlowType
{
    private const INTERESTS = ['Board games', 'Climbing', 'Cooking', 'Drawing', 'Gardening', 'Hiking', 'Movies', 'Music', 'Photography', 'Reading', 'Swimming', 'Travel'];

    public function buildFormFlow(FormFlowBuilderInterface $builder, array $options): void
    {
        $builder
            ->addStep('name', TextType::class, [
                'label' => 'What is your first name?',
                'attr' => ['autocomplete' => 'given-name'],
            ])
            ->addStep('birthday', BirthdayType::class, [
                'label' => 'When were you born?',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'attr' => ['autocomplete' => 'bday'],
            ])
            ->addStep('interests', ChoiceType::class, [
                'label' => 'What do you like?',
                'help' => 'Pick at least 3.',
                'choices' => array_combine(self::INTERESTS, self::INTERESTS),
                'expanded' => true,
                'multiple' => true,
            ])
            ->addStep('bio', TextareaType::class, [
                'label' => 'How would you introduce yourself?',
                'help' => 'Between 20 and 200 characters.',
            ])
        ;

        // The Enter key clicks the first button: it has to go forward
        $builder
            ->add('next', NextFlowType::class, [
                'label' => 'Continue',
                'attr' => ['class' => 'border-purple bg-purple'],
            ])
            ->add('finish', FinishFlowType::class, [
                'label' => 'Create my profile',
                'attr' => ['class' => 'border-purple bg-purple'],
            ])
            ->add('previous', PreviousFlowType::class, [
                'label' => 'Back',
                // Keeps what you typed, even if it is not valid yet
                'clear_submission' => false,
                'validate' => false,
                'validation_groups' => false,
                'attr' => ['class' => 'border-transparent bg-transparent px-0 text-body-text'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Profile::class,
            'step_property_path' => 'currentStep',
        ]);
    }
}
