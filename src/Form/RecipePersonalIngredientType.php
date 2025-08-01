<?php

declare(strict_types=1);


namespace App\Form;

use App\Entity\Ingredient;
use App\Entity\RecipeIngredient;


use App\Entity\RecipePersonalIngredient;
use App\Entity\Unit;

use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RecipePersonalIngredientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('personalIngredientName', TextType::class, [
                'label' => false,
                'required' => false,
                'attr' => [
                    'placeholder' => 'Nom de l\'ingrédient'
                ],
            ])
            ->add('quantity', NumberType::class, [
                'label' => false,
                'attr' => [
                    'placeholder' => '...',
                    'min' => 0,
                ],
                'required' => false,
            ])
            ->add('unit', EntityType::class, [
                'label' => false,
                'class' => Unit::class,
                'required' => false,
                'attr' => [
                    'class' => 'S2Simple',
                ],
                'choice_label' => 'symbol',
            ])
        ;
    }



    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RecipePersonalIngredient::class,
        ]);
    }
}