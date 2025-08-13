<?php

namespace App\Controller;

use App\Repository\RecipeRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET', 'POST'])]
    public function login(
        RecipeRepository $recipeRepository,
    ): Response {
        $recipes = $recipeRepository->lastRecipeCreatedPublic();

        return $this->render('home/index.html.twig', [
            'recipes' => $recipes
        ]);
    }
}
