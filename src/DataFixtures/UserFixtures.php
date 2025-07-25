<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $userPasswordHasher
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        foreach ($this->getData() as $element){
            $user = new User();
            $user
                ->setEmail($element['email'])
                ->setRoles($element['role'])
                ->setFirstName($element['firstName'])
                ->setLastName($element['lastName']);

            $hashedPassword = $this->userPasswordHasher->hashPassword($user, $element['password']);
            $user->setPassword($hashedPassword);

            $this->entityManager->persist($user);
        }

        $manager->flush();
    }

    public function getData(): array
    {
        return [
            [
                "email" => "admin@exemple.com",
                "password" => "adminpassword",
                'firstName' => 'Admin',
                'lastName' => 'Exemple',
                "role" => ['ROLE_ADMIN']
            ],
            [
                "email" => "user@exemple.com",
                "password" => "userpassword",
                'firstName' => 'User',
                'lastName' => 'Exemple',
                "role" => ['ROLE_USER']
            ]
        ];
    }
}
