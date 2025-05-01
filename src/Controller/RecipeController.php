<?php


namespace App\Controller;

use App\Entity\Recipe;
use App\Entity\RecipeIngredient;
use App\Entity\RecipeSearch;
use App\Entity\Steps;
use App\Form\RecipeSearchType;
use App\Form\RecipeType;
use App\Repository\RecipeRepository;
use Doctrine\Migrations\Configuration\Exception\FileNotFound;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\String\Slugger\SluggerInterface;

class RecipeController extends AbstractController
{
    public function __construct(
//        private readonly EntityManagerInterface $entityManager,
        private readonly RequestStack $session,
    ) {
    }


    #[Route('/recipe', name: 'recipe_search')]
    public function index(
        RecipeRepository $recipeRepository,
        Request $request,
    ): Response
    {
        $search = new RecipeSearch();
        $form = $this->createForm(
            RecipeSearchType::class,
            $search,
        [
            'method' => 'GET',
        ]);

        $form->handleRequest($request);
        $this->session->getSession()->set('recipe', $search);

        $recipes = $recipeRepository->findAll();

        return $this->render('recipe/index.html.twig', [
            'recipes' => $recipes,
            'form' => $form->createView(),
        ]);
    }    
    
    #[Route('/recipe/ajax', name: 'recipe_search_ajax')]
    public function searchAjax(
        Request $request,
        RecipeRepository $recipeRepository,
    ): Response
    {
        $titleRecipe = $request->query->get('titleRecipe');
        $typeRecipe = $request->query->get('typeRecipe');
        $categoryRecipe = $request->query->get('categoryRecipe');

        $recipes = $recipeRepository->findByFilters($titleRecipe, $typeRecipe, $categoryRecipe);

        return $this->render('recipe/index.html.twig', [
            'recipes' => $recipes,
        ]);
    }
    
    #[Route('/recipe/new', name: 'recipe_new')]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $recipe = new Recipe;

        for ($i = 0; $i < 3; $i++){
            $step = new Steps;
            $step->setSort($i);
            $recipe->addStep($step);
            $recipe->addRecipeIngredient(new RecipeIngredient());
        }

        $form = $this->createForm(RecipeType::class, $recipe);

        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('recipe_images_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                    throw new FileNotFound($e->getMessage());
                }
                $recipe->setPathImage($newFilename);
            }


            $entityManager->persist($recipe);
            $entityManager->flush();

            $this->addFlash('success', 'La recette a été ajoutée avec succès !');

            return $this->redirectToRoute('recipe_search');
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
    public function show(
        Recipe $recipe,
    ): Response
    {
        return $this->render('recipe/show.html.twig', [
            'recipe' => $recipe,
        ]);
    
    }    


}
