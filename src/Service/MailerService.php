<?php

declare(strict_types=1);


namespace App\Service;

use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class MailerService
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly LoggerInterface $logger,
    )
    {
    }

    /**
     * @throws TransportExceptionInterface
     */
    public function sendVerifiedEmail(string $to, string $username, string $token): void
    {
        $urlWithToke = "http://localhost:8080/register/verify?token=$token";

        $email = (new Email())
            ->from('no-reply@emie.fr')
            ->to($to)
            ->subject('Vérification de ton adresse mail')
            ->text("Bienvenue $username")
            ->html("Bienvenue $username,<br><br>Merci de vérifier ton adresse mail en cliquant sur ce lien : <a href=\"$urlWithToke\">Valider mon compte</a>");
        ;

        try {
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            $this->logger->error('Erreur lors de l\'envoi du mail : ' . $e->getMessage());
            throw $e;
        }
    }
}