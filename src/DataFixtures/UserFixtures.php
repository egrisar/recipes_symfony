<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * @phpstan-type UserFixture array{
 *     email: string,
 *     password: string,
 *     firstName: string,
 *     lastName: string,
 *     roles: list<string>
 * }
 */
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
                ->setRoles($element['roles'])
                ->setFirstName($element['firstName'])
                ->setLastName($element['lastName']);

            $hashedPassword = $this->userPasswordHasher->hashPassword($user, $element['password']);
            $user->setPassword($hashedPassword);

            $this->entityManager->persist($user);
        }

        $manager->flush();
    }

    /**
     * @return list<UserFixture>
     */
    public function getData(): array
    {
        return [
            [
                "email" => "admin@exemple.com",
                "password" => "adminpassword",
                'firstName' => 'Admin',
                'lastName' => 'Exemple',
                "roles" => ['ROLE_ADMIN']
            ],
            [
                "email" => "user@exemple.com",
                "password" => "userpassword",
                'firstName' => 'User',
                'lastName' => 'Exemple',
                "roles" => ['ROLE_USER']
            ]
        ];
    }
}
