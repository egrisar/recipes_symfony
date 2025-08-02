<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function load(ObjectManager $manager): void
    {
        foreach ($this->getData() as $element) {
            $category = new Category();
            $category->setLabel($element['label']);
            $this->entityManager->persist($category);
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
                "label" => "Sucrée"
            ],
            [
                "label" => "Salée"
            ]
        ];
    }
}
