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

use App\Form\ReportForm;
use App\Service\DemoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/demos/turbo/dialog-form')]
final class DialogFormDemoController extends AbstractController
{
    #[Route('', name: 'app_demo_turbo_dialog_form', methods: ['GET'])]
    public function show(DemoRepository $demoRepository): Response
    {
        $demo = $demoRepository->find('turbo', 'dialog-form');

        return $this->render($demo->getTemplate(), [
            'demo' => $demo,
            'relatedLiveDemo' => $demoRepository->find('live-component', 'product-form'),
        ]);
    }

    #[Route('/report', name: 'app_demo_turbo_dialog_form_report', methods: ['GET', 'POST'])]
    public function report(Request $request): Response
    {
        $form = $this->createForm(ReportForm::class, options: ['action' => $this->generateUrl('app_demo_turbo_dialog_form_report')]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // In your app, save the report here

            return $this->redirectToRoute('app_demo_turbo_dialog_form_sent', status: Response::HTTP_SEE_OTHER);
        }

        return $this->render('demos/turbo/dialog_form/_report.html.twig', ['form' => $form]);
    }

    #[Route('/sent', name: 'app_demo_turbo_dialog_form_sent', methods: ['GET'])]
    public function sent(): Response
    {
        return $this->render('demos/turbo/dialog_form/_sent.html.twig');
    }
}
