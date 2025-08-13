<?php

namespace App\Repository;

use App\Entity\Recipe;
use App\Entity\RecipeSearch;
use App\Entity\Type;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Persistence\ManagerRegistry;
use phpDocumentor\Reflection\Types\Boolean;

/**
 * @extends ServiceEntityRepository<Recipe>
 */
class RecipeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Recipe::class);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findBySearch(RecipeSearch $search, bool $favoris, bool $public, User $owner = null): array
    {
        $qb = $this->createQueryBuilder('r');


        if ($owner) {
            $qb->andWhere('r.owner = :owner')
                ->setParameter('owner', $owner);
        }

        if ($favoris) {
            $qb->andWhere('r.favoris = :favoris')
                ->setParameter('favoris', true);
        }

        if ($public) {
            $qb->andWhere('r.isPublic = :public')
                ->setParameter('public', true);
        }

        if ($search->getTitleRecipe()) {
            $qb->andWhere('r.title LIKE :title')
                ->setParameter('title', '%' . $search->getTitleRecipe() . '%');
        }

        if ($search->getCategoryRecipe()) {
            $qb->andWhere('r.category = :category')
                ->setParameter('category', $search->getCategoryRecipe());
        }

        if ($search->getTypeRecipe()) {
            $qb->andWhere('r.type = :type')
                ->setParameter('type', $search->getTypeRecipe());
        }

        /** @var list<array<string, mixed>> $result */
        $result = $qb->getQuery()->getArrayResult();

        return $result;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function lastRecipeCreatedPublic(): array
    {
        $qb = $this->createQueryBuilder('r')
            ->andWhere('r.isPublic = :public')
            ->setParameter('public', true)
            ->setMaxResults(6)
        ;


        /** @var list<array<string, mixed>> $result */
        $result = $qb->getQuery()->getArrayResult();

        return $result;
    }
}
