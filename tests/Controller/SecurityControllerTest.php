<?php

declare(strict_types=1);


namespace App\Tests\Controller;


use App\Tests\WebTestCase;

class SecurityControllerTest extends WebTestCase
{
    public function testLogin() {
        $client = static::createClient();
        $client->request('GET', '/login');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Connexion');
    }

    public function testRegister()
    {
        $client = $this->clientPublic();
        $crawler = $client->request('GET', '/register');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Inscription');

        $form = $crawler->selectButton('S\'inscrire')->form([
            'register[email]' => 'test@test.com',
            'register[password][first]' => 'password123.',
            'register[password][second]' => 'password123.',
            'register[firstname]' => 'Test',
            'register[lastname]' => 'Test',
        ]);

        $client->submit($form);
        $this->assertResponseRedirects('/login');
        $client->followRedirect();

        $this->assertSelectorTextContains(
            '.toast-body',
            'Inscription réussie, veuillez valider votre compte.'
        );
    }

    public function testAccount() {
        $client = $this->clientRoleUser();
        $client->request('GET', '/account/show');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Mon compte');
    }

    public function testAccountEdit() {
        $client = $this->clientRoleUser();
        $client->request('GET', '/account/edit');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Mon compte');
    }

    public function testLogout() {
        $client = $this->clientRoleUser();
        $client->request('GET', '/logout');

        $this->assertResponseRedirects('/login');
    }

    public function testVerifiedWithoutToken()
    {
        $client = $this->clientPublic();
        $client->request('GET', '/register/verify');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testVerifiedWithInvalidToken()
    {
        $client = $this->clientPublic();
        $client->request('GET', '/register/verify?token=invalid');

        $this->assertResponseRedirects('/login');
        $client->followRedirect();

        $this->assertSelectorTextContains(
            '.toast-body',
            'Ce lien de validation n\'est plus valide.'
        );
    }
}