<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Unit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class UnitFixtures extends Fixture
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function load(ObjectManager $manager): void
    {
        foreach ($this->getData() as $element) {
            $unit = new Unit();
            $unit->setLabel($element['label']);
            $unit->setSymbol($element['symbol']);
            $this->entityManager->persist($unit);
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
                "label" => "Gramme",
                "symbol" => "gr"
            ],
            [
                "label" => "Centilitre",
                "symbol" => "cl"
            ]
        ];
    }
}
