<?php


namespace App\Controller;

use App\Entity\Recipe;
use App\Form\RecipeType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;  

class RecipeController extends AbstractController
{
    #[Route('/recipe', name: 'recipe_search')]
    public function search(): Response
    {
        return $this->render('recipe/search.html.twig', [
        ]);
    
    }    
    
    #[Route('/recipe/new', name: 'recipe_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $recipe = new Recipe;
        $form = $this->createForm(RecipeType::class, $recipe);

        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($recipe);
            $entityManager->flush();

            $this->addFlash('success', 'La recette a été ajoutée avec succès !');

            return $this->redirectToRoute('recipe_show', ['id' => $recipe->getId()]);
        }

        return $this->render('recipe/form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/recipe/{id}/edit', name: 'recipe_edit')]
    public function edit(Request $request, EntityManagerInterface $entityManager, int $id): Response
    {
        $recipe = new Recipe;
        $form = $this->createForm(RecipeType::class, $recipe);

        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($recipe);
            $entityManager->flush;

            $this->addFlash('success', 'La recette a été ajoutée avec succès !');

            return $this->redirectToRoute('recipe_show', ['id' => $id]);
        }

        return $this->render('recipe/form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/recipe/favoris', name: 'recipe_favoris')]
    public function favoris(): Response
    {
        return $this->render('recipe/favoris.html.twig', [
        ]);
    
    } 
    
    #[Route('/recipe/{id}/show', name: 'recipe_show')]
    public function show(): Response
    {
        return $this->render('recipe/show.html.twig', [
        ]);
    
    }    


}
