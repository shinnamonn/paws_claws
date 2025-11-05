<?php

namespace App\Controller;

use App\Entity\Products;
use App\Form\ProductsType;
use App\Repository\ProductsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_main', methods: ['GET','POST'])]
    public function index(Request $request, ProductsRepository $productsRepository, EntityManagerInterface $em): Response
    {
        // list products
        $products = $productsRepository->findAll();

        // create form for modal
        $product = new Products();
        $form = $this->createForm(ProductsType::class, $product, [
            // If you use file upload, ensure enctype in twig (handled below)
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // if your ProductsType mapped 'image' as FileType mapped => false,
            // you must handle file move here (not included). This will persist the entity fields.
            $em->persist($product);
            $em->flush();

            // redirect to avoid duplicate form submission and to show product on main page
            return $this->redirectToRoute('app_main');
        }

        return $this->render('index.html.twig', [
            'products' => $products,
            'form_create_product' => $form->createView(),   // <-- THIS is required
        ]);
    }
}
