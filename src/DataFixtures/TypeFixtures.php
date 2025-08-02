<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Type;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class TypeFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $categories = $this->getCategoryByLabel([
            'Sucrée',
            'Salée'
        ]);

        foreach ($this->getData() as $element) {
            $type = new Type();
            $type->setLabel($element['label']);

            if (isset($categories[$element['category']])) {
                $type->setCategory($categories[$element['category']]);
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
                "label" => "Base",
                "category" => "Sucrée"
            ],
            [
                "label" => "Complexe",
                "category" => "Sucrée"
            ]
        ];
    }

    /**
     * @param string[] $labels
     * @return Category[]
     */
    private function getCategoryByLabel(array $labels): array
    {
        $categories = [];
        $catRepository = $this->entityManager->getRepository(Category::class);

        foreach ($labels as $label) {
            $category = $catRepository->findOneBy(['label' => $label]);
            if ($category) {
                $categories[$label] = $category;
            }
        }

        return $categories;
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
        ];
    }
}
