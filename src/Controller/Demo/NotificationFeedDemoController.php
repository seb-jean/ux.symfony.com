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

final class NotificationFeedDemoController extends AbstractController
{
    #[Route('/demos/translator/notification-feed', name: 'app_demo_translator_notification_feed')]
    public function __invoke(DemoRepository $demoRepository): Response
    {
        $demo = $demoRepository->find('translator', 'notification-feed');

        return $this->render($demo->getTemplate(), [
            'demo' => $demo,
            'relatedLiveDemo' => $demoRepository->find('live-component', 'live-remove'),
            // In your app, they come from the database, then from Mercure
            'notifications' => [
                ['emoji' => '🦉', 'message' => 'notification_likes', 'parameters' => ['name' => 'Luna', 'count' => 1]],
                ['emoji' => '🐼', 'message' => 'notification_messages', 'parameters' => ['name' => 'Mochi', 'count' => 1]],
                ['emoji' => '🐕', 'message' => 'notification_distance', 'parameters' => ['name' => 'Rex', 'distance' => 1.5]],
            ],
        ]);
    }
}
