<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard')]
    public function index(): Response
    {
        return $this->render('admin_dashboard.html.twig');
    }

    #[Route('/admin/product/new', name: 'admin_product_new')]
    public function new(): Response
    {
        return $this->render('admin_new.html.twig');
    }
}
