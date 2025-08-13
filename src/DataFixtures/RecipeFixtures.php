<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Recipe;
use App\Entity\Type;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Filesystem\Filesystem;

class RecipeFixtures extends Fixture implements DependentFixtureInterface
{
    private const CATEGORY_SUCRE = "Sucrée";
    private const CATEGORY_SALE = "Salée";

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $filesystem = new Filesystem();
        $sourceDir = __DIR__ . '/images';
        $targetDir = __DIR__ . '/../../public/uploads';

        if (!$filesystem->exists($targetDir)) {
            $filesystem->mkdir($targetDir, 0755);
        }

        $ownerRepository = $this->entityManager->getRepository(User::class);
        $owner = $ownerRepository->findOneBy(['email' => 'admin@exemple.com']);
        $types = $this->getTypeByLabel([
            'Base',
            'Complexe',
        ]);

        $categories = $this->getCategoryByLabel([
            self::CATEGORY_SUCRE,
            self::CATEGORY_SALE,
        ]);

        foreach ($this->getData() as $element) {
            $imageName = $element['pathImage'];
            $filesystem->copy(
                $sourceDir . '/' . $imageName,
                $targetDir . '/' . $imageName,
                true
            );

            $recipe = new Recipe();
            $recipe->setTitle($element['title'])
                ->setOwner($owner)
                ->setIsPublic(true)
                ->setPathImage($element['pathImage'])
            ;

            if (isset($types[$element['type']])) {
                $recipe->setType($types[$element['type']]);
            }

            if (isset($categories[$element['category']])) {
                $recipe->setCategory($categories[$element['category']]);
            }

            $this->entityManager->persist($recipe);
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
                "title" => "Tarte chocolat-caramel",
                "category" => "Sucrée",
                "type" => "Base",
                "pathImage" => "tarte_choco_caramel.png"
            ],
            [
                "title" => "Tarte au citron",
                "category" => "Sucrée",
                "type" => "Base",
                "pathImage" => "tarte_citron.png"
            ],
            [
                "title" => "Tarte au chocolat",
                "category" => "Sucrée",
                "type" => "Base",
                "pathImage" => "tarte_choco.png"
            ],
            [
                "title" => "Fraisier",
                "category" => "Sucrée",
                "type" => "Base",
                "pathImage" => "fraisier.png"
            ],
            [
                "title" => "Gâteau à l'orange",
                "category" => "Sucrée",
                "type" => "Base",
                "pathImage" => "gateau_orange.png"
            ],
            [
                "title" => "Moelleux au chocolat",
                "category" => "Sucrée",
                "type" => "Base",
                "pathImage" => "cake_choco.png"
            ],
        ];
    }

    /**
     * @param string[] $labels
     * @return Type[]
     */
    private function getTypeByLabel(array $labels): array
    {
        $types = [];
        $typeRepository = $this->entityManager->getRepository(Type::class);

        foreach ($labels as $label) {
            $type = $typeRepository->findOneBy(['label' => $label]);
            if ($type) {
                $types[$label] = $type;
            }
        }

        return $types;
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
            TypeFixtures::class,
            UserFixtures::class
        ];
    }
}
