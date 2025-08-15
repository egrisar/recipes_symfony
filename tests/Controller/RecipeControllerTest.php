<?php

declare(strict_types=1);


namespace App\Tests\Controller;


use App\Repository\RecipeRepository;
use App\Tests\WebTestCase;

class RecipeControllerTest extends WebTestCase
{
    public function testRecipe() {
        $client = $this->clientRoleUser();
        $client->request('GET', '/recipe');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists(".recipe-result");
    }

    public function testRecipePublic() {
        $client = $this->clientPublic();
        $client->request('GET', '/recipe/public');

        $recipeRepo = static::getContainer()->get(RecipeRepository::class);

        $recipePublic = $recipeRepo->findOneBy(['isPublic' => true]);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists(".recipe-result");
        $this->assertSelectorTextContains('.titleRecipe', $recipePublic->getTitle());
    }

    public function testRecipeFavoris() {
        $client = $this->clientRoleUser();
        $client->request('GET', '/recipe/favoris');


        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists(".recipe-result");
        $this->assertSelectorTextContains('p', 'Aucune recette');
    }

    public function testNewRecipeInvalidForm()
    {
        $client = $this->clientRoleUser();
        $crawler = $client->request('GET', '/recipe/new');

        $form = $crawler->selectButton('Enregistrer')->form();

        $client->submit($form);
        $this->assertResponseStatusCodeSame(500);
    }

    public function testNewRecipeValidForm()
    {
        $client = $this->clientRoleUser();
        $crawler = $client->request('GET', '/recipe/new');

        $form = $crawler->selectButton('Enregistrer')->form([
            'recipe[title]' => 'Test Recipe',
        ]);

        $client->submit($form);
        $this->assertResponseRedirects();
        $client->followRedirect();
        $this->assertSelectorExists(".recipe-result");
    }

    public function testEditRecipe()
    {
        $client = $this->clientRoleUser();

        $recipeRepo = static::getContainer()->get(RecipeRepository::class);

        $recipe = $recipeRepo->findOneBy(['title' => 'Moelleux au chocolat']);

        $client->request('GET', '/recipe/' . $recipe->getId() . '/edit');

        $this->assertResponseIsSuccessful();
        $this->assertInputValueSame('recipe[title]', 'Moelleux au chocolat');
    }

    public function testShowRecipe()
    {
        $client = $this->clientRoleUser();

        $recipeRepo = static::getContainer()->get(RecipeRepository::class);

        $recipe = $recipeRepo->findOneBy(['title' => 'Moelleux au chocolat']);

        $client->request('GET', '/recipe/' . $recipe->getId() . '/show');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('div', 'Moelleux au chocolat');
    }
}