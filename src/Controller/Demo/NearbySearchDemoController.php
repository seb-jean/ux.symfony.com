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

final class NearbySearchDemoController extends AbstractController
{
    #[Route('/demos/map/nearby-search', name: 'app_demo_map_nearby_search')]
    public function __invoke(DemoRepository $demoRepository): Response
    {
        $demo = $demoRepository->find('map', 'nearby-search');

        return $this->render($demo->getTemplate(), [
            'demo' => $demo,
            'relatedLiveDemo' => $demoRepository->find('live-component', 'chartjs'),
        ]);
    }
}
