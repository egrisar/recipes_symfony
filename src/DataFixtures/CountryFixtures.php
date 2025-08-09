<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Country;
use App\Entity\Gender;
use App\Entity\User;
use App\Service\CountryService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * @phpstan-type CountryFixture array{
 *     name: string,
 *     code: string,
 * }
 */
class CountryFixtures extends Fixture
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CountryService $countryService,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $countries = $this->countryService->getAllCountries();

        foreach ($countries as $element) {
            $country = new Country();
            $country
                ->setName($element['name'])
                ->setCode($element['code'])
            ;

            $this->entityManager->persist($country);
        }

        $manager->flush();
    }
}
