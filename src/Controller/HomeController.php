<?php


namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class HomeController extends AbstractController
{
    /**
     * @Route("/", name="home")
     */
    public function index(): Response
    {
        $message = "Bienvenue sur ma page d'accueil !";

        return $this->render('home/index.html.twig', [
            'message' => $message,
        ]);
    
    }
}
