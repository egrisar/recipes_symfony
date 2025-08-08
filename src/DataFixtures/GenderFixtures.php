<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Gender;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


/**
 * @phpstan-type GenderFixture array{
 *     name: string,
 * }
 */
class GenderFixtures extends Fixture
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        foreach ($this->getData() as $element) {
            $gender = new Gender();
            $gender
                ->setName($element['name']);



            $this->entityManager->persist($gender);
        }

        $manager->flush();
    }

    /**
     * @return list<GenderFixture>
     */
    public function getData(): array
    {
        return [
            [
                "name" => "Homme",
            ],
            [
                "name" => "Femme",
            ],
            [
                "name" => "Non binaire",
            ],
            [
                "name" => "Autre",
            ],
        ];
    }
}
