<?php

namespace App\Entity;

use App\Repository\RecipeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use phpDocumentor\Reflection\Types\Boolean;

class RecipeSearch
{
    private string $titleRecipe;

    private string $typeRecipe;
    private string $categoryRecipe;

    /**
     * @return string
     */
    public function getTitleRecipe(): string
    {
        return $this->titleRecipe;
    }

    /**
     * @param string $titleRecipe
     */
    public function setTitleRecipe(string $titleRecipe): void
    {
        $this->titleRecipe = $titleRecipe;
    }

    /**
     * @return string
     */
    public function getTypeRecipe(): string
    {
        return $this->typeRecipe;
    }

    /**
     * @param string $typeRecipe
     */
    public function setTypeRecipe(string $typeRecipe): void
    {
        $this->typeRecipe = $typeRecipe;
    }

    /**
     * @return string
     */
    public function getCategoryRecipe(): string
    {
        return $this->categoryRecipe;
    }

    /**
     * @param string $categoryRecipe
     */
    public function setCategoryRecipe(string $categoryRecipe): void
    {
        $this->categoryRecipe = $categoryRecipe;
    }

}