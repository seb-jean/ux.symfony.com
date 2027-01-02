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

final class CompatibilityRadarDemoController extends AbstractController
{
    #[Route('/demos/chartjs/compatibility-radar', name: 'app_demo_chartjs_compatibility_radar')]
    public function __invoke(DemoRepository $demoRepository): Response
    {
        $demo = $demoRepository->find('chartjs', 'compatibility-radar');

        return $this->render($demo->getTemplate(), [
            'demo' => $demo,
            'relatedLiveDemo' => $demoRepository->find('live-component', 'chartjs'),
        ]);
    }
}
