<?php

namespace App\Entity;

use App\Repository\RecipeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use phpDocumentor\Reflection\Types\Boolean;

class RecipeSearch
{
    private ?string $titleRecipe = null;

    private ?Type $typeRecipe = null;
    private ?Category $categoryRecipe = null;

    /**
     * @return string|null
     */
    public function getTitleRecipe(): ?string
    {
        return $this->titleRecipe;
    }

    /**
     * @param string|null $titleRecipe
     * @return RecipeSearch
     */
    public function setTitleRecipe(?string $titleRecipe): self
    {
        $this->titleRecipe = $titleRecipe;

        return $this;
    }

    /**
     * @return Type|null
     */
    public function getTypeRecipe(): ?Type
    {
        return $this->typeRecipe;
    }

    /**
     * @param Type|null $typeRecipe
     * @return RecipeSearch
     */
    public function setTypeRecipe(?Type $typeRecipe): self
    {
        $this->typeRecipe = $typeRecipe;

        return $this;
    }

    /**
     * @return Category|null
     */
    public function getCategoryRecipe(): ?Category
    {
        return $this->categoryRecipe;
    }

    /**
     * @param Category|null $categoryRecipe
     * @return RecipeSearch
     */
    public function setCategoryRecipe(?Category $categoryRecipe): self
    {
        $this->categoryRecipe = $categoryRecipe;

        return $this;
    }
}
