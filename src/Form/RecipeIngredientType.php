<?php

declare(strict_types=1);


namespace App\Form;

use App\Entity\Ingredient;
use App\Entity\RecipeIngredient;


use App\Repository\IngredientRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use \Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RecipeIngredientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('ingredient', EntityType::class, [
                'label' => false,
                'class' => Ingredient::class,
                'required' => false,
                'choice_label' => function (Ingredient $ingredient) {
                    return sprintf(
                        '%s (%s)',
                        $ingredient->getLabel(),
                        $ingredient->getUnit()?->getSymbol()
                    );
                },
                'attr' => [
                    'class' => 'S2Simple ingredient-select',
                ]
            ])
            ->add('quantity', NumberType::class, [
                'label' => false,
                'attr' => [
                    'placeholder' => '...',
                    'min' => 0,
                    'class' => 'w-50'
                ],
                'required' => false,
            ])
        ;
    }



    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RecipeIngredient::class,
        ]);
    }
}