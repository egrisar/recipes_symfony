<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Country;
use App\Entity\Gender;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * @phpstan-type UserFixture array{
 *     email: string,
 *     password: string,
 *     firstName: string,
 *     lastName: string,
 *     verified: bool,
 *     gender: string,
 *     country: string,
 *     roles: list<string>
 * }
 */
class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $userPasswordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $countries = $this->getCountryByNames([
            'France',
            'Belgique',
            'Mexique',
        ]);

        $genders = $this->getGenderByNames([
            'Homme',
            'Femme'
        ]);

        foreach ($this->getData() as $element) {
            $user = new User();
            $user
                ->setEmail($element['email'])
                ->setRoles($element['roles'])
                ->setVerified($element['verified'])
                ->setFirstName($element['firstName'])
                ->setLastName($element['lastName']);

            if (isset($genders[$element['gender']])) {
                $user->setGender($genders[$element['gender']]);
            }

            if (isset($countries[$element['country']])) {
                $user->setCountry($countries[$element['country']]);
            }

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
                'country' => 'France',
                'gender' => 'Homme',
                "roles" => ['ROLE_ADMIN'],
                'verified' => true,
            ],
            [
                "email" => "user@exemple.com",
                "password" => "userpassword",
                'firstName' => 'User',
                'lastName' => 'Exemple',
                'country' => 'Mexico',
                'gender' => 'Femme',
                "roles" => ['ROLE_USER'],
                'verified' => true,
            ]
        ];
    }

    /**
     * @param string[] $names
     * @return Gender[]
     */
    private function getGenderByNames(array $names): array
    {
        $genders = [];
        $genderRepository = $this->entityManager->getRepository(Gender::class);

        foreach ($names as $name) {
            $gender = $genderRepository->findOneBy(['name' => $name]);
            if ($gender) {
                $genders[$name] = $gender;
            }
        }

        return $genders;
    }

    /**
     * @param string[] $names
     * @return Country[]
     */
    private function getCountryByNames(array $names): array
    {
        $countries = [];
        $countryRepository = $this->entityManager->getRepository(Country::class);

        foreach ($names as $name) {
            $country = $countryRepository->findOneBy(['name' => $name]);
            if ($country) {
                $countries[$name] = $country;
            }
        }

        return $countries;
    }

    public function getDependencies(): array
    {
        return [
            GenderFixtures::class,
            CountryFixtures::class,
        ];
    }
}
