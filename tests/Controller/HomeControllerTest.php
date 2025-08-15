<?php

declare(strict_types=1);


namespace App\Tests\Controller;


use App\Tests\WebTestCase;

class HomeControllerTest extends WebTestCase
{
    public function testHome() {
        $client = $this->clientPublic();

        $client->request('GET', '/');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h3', 'Votre carnet de recette, toujours à portée de main');
    }
}