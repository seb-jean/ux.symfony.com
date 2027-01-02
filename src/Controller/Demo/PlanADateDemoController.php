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

use App\Service\DemoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PlanADateDemoController extends AbstractController
{
    #[Route('/demos/calendar-link/plan-a-date', name: 'app_demo_calendar_link_plan_a_date')]
    public function __invoke(DemoRepository $demoRepository): Response
    {
        $demo = $demoRepository->find('calendar-link', 'plan-a-date');

        return $this->render($demo->getTemplate(), [
            'demo' => $demo,
            'relatedLiveDemo' => $demoRepository->find('live-component', 'dependent-form-fields'),
        ]);
    }
}
