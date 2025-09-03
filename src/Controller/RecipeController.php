<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Note;
use App\Entity\Recipe;
use App\Entity\RecipeIngredient;
use App\Entity\RecipeSearch;
use App\Entity\Steps;
use App\Entity\User;
use App\Exception\NotFoundException;
use App\Exception\UserNotFoundException;
use App\Form\RecipeSearchType;
use App\Form\RecipeType;
use App\Repository\NoteRepository;
use App\Repository\RecipeRepository;
use App\Service\Export\RecipeExportService;
use Doctrine\Migrations\Configuration\Exception\FileNotFound;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Finder\Exception\DirectoryNotFoundException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\String\Slugger\SluggerInterface;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class RecipeController extends AbstractController
{
    private const ERROR_USER_UNKNOWN = 'Utilisateur inconnu';

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @throws \Exception
     */
    #[Route('/recipe/favoris/ajax', name: 'recipe_search_ajax_favoris')]
    #[Route('/recipe/favoris', name: 'recipe_search_favoris')]
    #[Route('/recipe/ajax', name: 'recipe_search_ajax')]
    #[Route('/recipe', name: 'recipe_search')]
    #[Route('/recipe/public/ajax', name: 'recipe_search_public_ajax')]
    #[Route('/recipe/public', name: 'recipe_search_public')]
    public function search(
        Request $request,
        RecipeRepository $recipeRepository,
    ): Response {
        $search = new RecipeSearch();

        $form = $this->createForm(RecipeSearchType::class, $search, [
            'method' => 'GET',
        ]);

        $form->handleRequest($request);

        $route = $request->get('_route');

        if (!is_string($route)) {
            throw new \InvalidArgumentException("Route parameter '_route' must be string");
        }

        $isFavoris = str_contains($route, 'favoris');
        $isPublic = str_contains($route, 'public');
        $isAjax = str_contains($route, 'ajax');
        $user = $this->getUser();

        if (!$user instanceof User && !$isPublic) {
            throw new UserNotFoundException(self::ERROR_USER_UNKNOWN);
        } else {
            $user = null;
        }

        $recipes = $recipeRepository->findBySearch($search, $isFavoris, $isPublic, $user);

        if ($isAjax) {
            return $this->render('recipe/_recipes_list.html.twig', [
                'recipes' => $recipes,
            ]);
        }

        return $this->render('recipe/index.html.twig', [
            'recipes' => $recipes,
            'form' => $form->createView(),
        ]);
    }

    public function cleanRecipeIngredientsAndSteps(Recipe $recipe): void
    {
        foreach ($recipe->getRecipeIngredient() as $recipeIngredient) {
            if ($recipeIngredient->getIngredient() === null || $recipeIngredient->getQuantity() === null) {
                $recipe->removeRecipeIngredient($recipeIngredient);
            }
        }
        foreach ($recipe->getSteps() as $step) {
            if ($step->getComment() === null) {
                $recipe->removeStep($step);
            }
        }

        foreach ($recipe->getRecipePersonalIngredients() as $recipePersonalIngredient) {
            if (
                $recipePersonalIngredient->getPersonalIngredientName() === null ||
                $recipePersonalIngredient->getQuantity() === null ||
                $recipePersonalIngredient->getUnit() === null
            ) {
                $recipe->removeRecipePersonalIngredient($recipePersonalIngredient);
            }
        }
    }

    /**
     * @throws \Exception
     */
    #[Route('/recipe/new', name: 'recipe_new')]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $recipe = new Recipe();

        for ($i = 0; $i < 3; $i++) {
            $step = new Steps();
            $step->setSort($i);
            $recipe->addStep($step);
            $recipe->addRecipeIngredient(new RecipeIngredient());
        }

        $form = $this->createForm(RecipeType::class, $recipe);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();

            if (!$user instanceof User) {
                throw new UserNotFoundException(self::ERROR_USER_UNKNOWN);
            }

            $recipe->setOwner($user);
            $recipe->setIsPublic(false);

            $imageFile = $form->get('image')->getData();
            if ($imageFile instanceof UploadedFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();

                try {
                    $directory = $this->getParameter('recipe_images_directory');
                    if (!is_string($directory)) {
                        throw new DirectoryNotFoundException("Directory parameter 'recipe_images_directory' must be string");
                    }
                    $imageFile->move($directory, $newFilename);
                } catch (FileException $e) {
                    throw new FileNotFound($e->getMessage());
                }
                $recipe->setPathImage($newFilename);
            }

            $this->cleanRecipeIngredientsAndSteps($recipe);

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
    public function edit(
        Request $request,
        Recipe $recipe,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(RecipeType::class, $recipe);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->cleanRecipeIngredientsAndSteps($recipe);

            $entityManager->persist($recipe);
            $entityManager->flush();

            $this->addFlash('success', 'La recette a été ajoutée avec succès !');

            return $this->redirectToRoute('recipe_show', ['id' => $recipe->getId()]);
        }

        return $this->render('recipe/form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/recipe/{id}/show', name: 'recipe_show')]
    public function show(
        Recipe $recipe,
    ): Response {
        return $this->render('recipe/show.html.twig', [
            'recipe' => $recipe,
            'recipeUrl' => $this->generateUrl(
                'recipe_show',
                ['id' => $recipe->getId()],
                UrlGeneratorInterface::ABSOLUTE_URL
            ),
        ]);
    }

    #[Route('/recipe/{id}/favoris', name: 'recipe_favoris')]
    public function favoris(
        Recipe $recipe,
    ): JsonResponse {
        $recipe->setFavoris(!$recipe->getFavoris());
        $this->entityManager->flush();

        return new JsonResponse(['success' => true]);
    }

    #[Route('/recipe/{id}/isPublic', name: 'recipe_isPublic')]
    public function isPublic(
        Recipe $recipe,
    ): JsonResponse {
        $recipe->setIsPublic(!$recipe->isPublic());
        $this->entityManager->flush();

        return new JsonResponse(['success' => true]);
    }

    /**
     * @throws \DateMalformedStringException
     */
    #[Route('/recipe/{id}/note', name: 'recipe_note', methods: ['POST'])]
    public function addNote(
        Request $request,
        Recipe $recipe,
    ): JsonResponse {
        $content = (string) $request->request->get('content');

        $note = new Note();
        $note
            ->setContent($content)
            ->setRecipe($recipe)
            ->setDate();

        $this->entityManager->persist($note);
        $this->entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'noteId' => $note->getId()
        ]);
    }


    /**
     * @throws \Exception
     */
    #[Route('/recipe/{id}/note', name: 'recipe_delete_note', methods: ['DELETE'])]
    public function deleteNote(
        Request $request,
        NoteRepository $noteRepository,
    ): JsonResponse {

        $noteId = (int) $request->request->get('id');
        $note = $noteRepository->findOneBy(['id' => $noteId]);

        if (!$note instanceof Note) {
            throw new NotFoundException("La note n'existe pas");
        }

        $this->entityManager->remove($note);
        $this->entityManager->flush();

        return new JsonResponse(['success' => true]);
    }

    /**
     * @throws \DateMalformedStringException
     */
    #[Route('/recipe/{id}/comment', name: 'recipe_comment', methods: ['POST'])]
    public function addComment(
        Request $request,
        Recipe $recipe,
    ): JsonResponse {

        $user = $this->getUser();

        if (!$user instanceof User) {
            throw new UserNotFoundException(self::ERROR_USER_UNKNOWN);
        }

        $content = (string) $request->request->get('content');

        $comment = new Comment();
        $comment
            ->setContent($content)
            ->setRecipe($recipe)
            ->setDate()
            ->setOwner($user);

        $this->entityManager->persist($comment);
        $this->entityManager->flush();

        return new JsonResponse(['success' => true]);
    }


    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    #[Route('/recipe/{id}/export', name: 'recipe_export', methods: ['GET'])]
    public function export(
        Recipe $recipe,
        RecipeExportService $recipeExportService
    ): Response {

       return $recipeExportService->export($recipe);
    }
}
