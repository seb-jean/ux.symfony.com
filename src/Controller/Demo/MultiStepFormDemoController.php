<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Controller\Demo;

use App\Form\ProfileForm;
use App\Model\Profile;
use App\Service\DemoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Flow\FormFlowInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MultiStepFormDemoController extends AbstractController
{
    #[Route('/demos/turbo/multi-step-form', name: 'app_demo_turbo_multi_step_form')]
    public function __invoke(Request $request, DemoRepository $demoRepository): Response
    {
        /** @var FormFlowInterface $form */
        $form = $this->createForm(ProfileForm::class, new Profile());
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $form->isFinished()) {
            $this->addFlash('multi_step_form_success', $form->getData());

            return $this->redirectToRoute('app_demo_turbo_multi_step_form');
        }

        return $this->render('demos/turbo/multi_step_form.html.twig', [
            'form' => $form->getStepForm(),
            'demo' => $demoRepository->find('turbo', 'multi-step-form'),
            'relatedLiveDemo' => $demoRepository->find('live-component', 'auto-validating-form'),
        ]);
    }
}
