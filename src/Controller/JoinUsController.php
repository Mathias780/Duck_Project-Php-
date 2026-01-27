<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JoinUsController extends AbstractController
{
    #[Route('/join', name: 'app_join')]
    public function index(): Response
    {
        return $this->render('join_us/join_us.html.twig', [
            'controller_name' => 'JoinUsController',
        ]);
    }
}
