<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard', methods: ['GET'])]
    public function index(): Response
    {
       
        $this->denyAccessUnlessGranted('ROLE_USER');

        return new Response('<h1>Welcome to the Dashboard! (Protected Area)</h1>');
    }
}
