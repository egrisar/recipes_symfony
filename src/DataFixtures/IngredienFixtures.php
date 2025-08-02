<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Ingredient;
use App\Entity\Type;
use App\Entity\Unit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class IngredienFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $units = $this->getUnitByLabel([
            'Gramme',
            'Centilitre'
        ]);

        foreach ($this->getData() as $element) {
            $type = new Ingredient();
            $type->setLabel($element['label']);

            if (isset($units[$element['unit']])) {
                $type->setUnit($units[$element['unit']]);
            }

            $this->entityManager->persist($type);
        }
        $manager->flush();
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function getData(): array
    {
        return [
            [
                "label" => "Farine",
                "unit" => "Gramme"
            ],
            [
                "label" => "Lait",
                "unit" => "Centilitre"
            ]
        ];
    }

    /**
     * @param string[] $labels
     * @return Unit[]
     */
    private function getUnitByLabel(array $labels): array
    {
        $units = [];
        $unitRepository = $this->entityManager->getRepository(Unit::class);

        foreach ($labels as $label) {
            $unit = $unitRepository->findOneBy(['label' => $label]);
            if ($unit) {
                $units[$label] = $unit;
            }
        }

        return $units;
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
        ];
    }
}
