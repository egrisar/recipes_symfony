<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Exception\SecurityException;
use App\Form\RegisterType;
use App\Repository\UserRepository;
use App\Service\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Form;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

class SecurityController extends AbstractController
{
    private const REGISTER_TWIG = 'security/account.html.twig';

    public function __construct(
        private readonly UserPasswordHasherInterface $userPasswordHasher,
        private readonly MailerService $mailerService,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }
    #[Route('/login', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(): Response
    {
        return $this->render('security/login.html.twig');
    }

    /**
     * @throws TransportExceptionInterface
     */
    #[Route('/register', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $user = new User();

        $form = $this->createForm(RegisterType::class, $user, [
            'mode' => 'register'
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $userPassword = $form->get('password')->getData();

            if (!is_string($userPassword)) {
                throw new NotFoundHttpException();
            }

            $hashedPassword = $this->userPasswordHasher->hashPassword($user, $userPassword);

            $user
                ->setPassword($hashedPassword)
                ->setRoles(['ROLE_USER'])
                ->setVerified(false)
                ->setVerifiedToken(Uuid::v4()->toRfc4122())
            ;

            $entityManager->persist($user);
            $entityManager->flush();

            $userEmail = $user->getEmail();
            $userLastName = $user->getLastname();
            $userVerifiedToken = $user->getVerifiedToken();

            if (!$userEmail || !$userLastName || !$userVerifiedToken) {
                throw new NotFoundHttpException();
            }

            $this->mailerService->sendVerifiedEmail($userEmail, $userLastName, $userVerifiedToken);

            $this->addFlash(
                'success',
                'Inscription réussie, veuillez valider votre compte.'
            );

            return $this->redirectToRoute('app_login');
        }

        return $this->render(self::REGISTER_TWIG, [
            'form' => $form->createView(),
            'register' => true
        ]);
    }

    #[Route('/register/verify', name: 'app_verified', methods: ['GET', 'POST'])]
    public function verified(
        Request $request,
        UserRepository $userRepository,
    ): Response {
        $tokenLink = $request->query->get('token');

        if (empty($tokenLink)) {
            throw new NotFoundHttpException();
        }

        $user = $userRepository->findOneBy(['verifiedToken' => $tokenLink]);

        if (empty($user)) {
            $this->addFlash(
                'error',
                'Ce lien de validation n\'est plus valide.'
            );
            return $this->redirectToRoute('app_login');
        }

        $user->setVerified(true);
        $user->setVerifiedToken(null);

        $this->entityManager->flush();

        $this->addFlash(
            'success',
            'Compte validé avec succès ! Veuillez vous connecter.'
        );
        return $this->redirectToRoute('app_login');
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new SecurityException('This should never be reached!');
    }

    #[Route('/account/show', name: 'account_show')]
    public function account(
        Request $request,
    ): Response {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw new NotFoundHttpException();
        }

        $form = $this->createForm(RegisterType::class, $user, [
            'mode' => 'show'
        ]);

        $form->handleRequest($request);

        return $this->render(self::REGISTER_TWIG, [
            'form' => $form->createView(),
            'register' => false,
        ]);
    }

    #[Route('/account/edit', name: 'account_edit')]
    public function accountedit(
        Request $request,
    ): Response {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw new NotFoundHttpException();
        }

        $form = $this->createForm(RegisterType::class, $user, [
            'mode' => 'edit'
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            return $this->redirectToRoute('account_show');
        }

        return $this->render(self::REGISTER_TWIG, [
            'form' => $form->createView(),
            'register' => false,
        ]);
    }
}
