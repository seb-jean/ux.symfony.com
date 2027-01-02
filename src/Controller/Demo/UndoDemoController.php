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

use App\Enum\Suggestion;
use App\Service\DemoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Turbo\TurboBundle;

#[Route('/demos/turbo/undo')]
final class UndoDemoController extends AbstractController
{
    private const HIDDEN = 'undo_demo.hidden';

    #[Route('', name: 'app_demo_turbo_undo', methods: ['GET'])]
    public function show(Request $request, DemoRepository $demoRepository): Response
    {
        $demo = $demoRepository->find('turbo', 'undo');

        return $this->render($demo->getTemplate(), [
            'demo' => $demo,
            'relatedLiveDemo' => $demoRepository->find('live-component', 'live-remove'),
            'suggestions' => Suggestion::cases(),
            'hidden' => $this->hidden($request),
        ]);
    }

    #[Route('/{suggestion}/{action}', name: 'app_demo_turbo_undo_toggle', requirements: ['action' => 'hide|show'], methods: ['POST'])]
    public function toggle(Suggestion $suggestion, string $action, Request $request): Response
    {
        $hidden = $this->hidden($request);
        $hidden[$suggestion->value] = 'hide' === $action;
        $request->getSession()->set(self::HIDDEN, $hidden);

        if (TurboBundle::STREAM_FORMAT === $request->getPreferredFormat()) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);

            return $this->render('demos/turbo/undo/toggle.stream.html.twig', [
                'suggestion' => $suggestion,
                'hidden' => $hidden,
            ]);
        }

        return $this->redirectToRoute('app_demo_turbo_undo', status: Response::HTTP_SEE_OTHER);
    }

    /**
     * @return array<string, bool>
     */
    private function hidden(Request $request): array
    {
        return $request->getSession()->get(self::HIDDEN, []);
    }
}
