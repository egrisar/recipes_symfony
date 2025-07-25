<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Recipe;
use App\Entity\RecipeSearch;
use App\Entity\Steps;
use App\Entity\Type;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;

class RecipeSearchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titleRecipe', TextType::class, [
                'label' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Recherche une recette...',
                ],
                'required' => false,
            ])
            ->add('typeRecipe', EntityType::class, [
                'class' => Type::class,
                'choice_label' => 'label',
                'choice_value' => 'id',
                'label' => false,
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ],
                'placeholder' => 'Type',
            ])
            ->add('categoryRecipe', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'label',
                'choice_value' => 'id',
                'label' => false,
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ],
                'placeholder' => 'Catégorie',
            ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RecipeSearch::class,
        ]);
    }
}
