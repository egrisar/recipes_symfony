<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Recipe;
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

class RecipeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => false,
                'attr' => [
                    'placeholder' => 'NOM DE LA RECETTE'
                ]
            ])
            ->add('image', FileType::class, [
                'label' => "Image de la recette",
                'label_attr' => [
                    'class' => 'form-label'
                ],
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'id' => 'uploadImage',
                    'accept' => "image/*"
                ],
                'constraints' => [
                    new File([
                            'maxSize' => '1024k',
                            'mimeTypes' => ['image/jpeg', 'image/png'],
                            'mimeTypesMessage' => 'Veuillez télécharger une image valide (JPEG ou PNG)',
                        ])
                ]
            ])
            ->add('category', EntityType::class, [
                'label' => false,
                'mapped' => false,
                'class' => Category::class,
                'choice_label' => 'label',
                'attr' => [
                    'class' => 'S2Simple',
                ]
            ])
            ->add('type', EntityType::class, [
                'label' => false,
                'class' => Type::class,
                'choice_label' => 'label',
                'attr' => [
                    'class' => 'S2Simple',
                ]
            ])
            ->add('cookingTime', IntegerType::class, [
                'label' => false,
                'attr' => [
                    'min' => 0,
                    'placeholder' => "...",
                ],
                'required' => false,

            ])
            ->add('cookingTemperature', IntegerType::class, [
                'label' => false,
                'attr' => [
                    'min' => 0,
                ],
                'required' => false,
            ])
            // INGREDIENTS
            ->add('recipeIngredient', CollectionType::class, [
                'entry_type' => RecipeIngredientType::class,
                'allow_add' => true,
                'by_reference' => false,
                'label' => false,
            ])
            // PERSONAL INGREDIENT
            ->add('recipePersonalIngredients', CollectionType::class, [
                'entry_type' => RecipePersonalIngredientType::class,
                'allow_add' => true,
                'by_reference' => false,
                'label' => false,
            ])
            // ETAPES
            ->add('steps', CollectionType::class, [
                'entry_type' => StepsType::class,
                'allow_add' => true,
                'by_reference' => false,
                'label' => false,
            ])



            ->add('save', SubmitType::class, [
                'label' => 'Sauvegarder la recette'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Recipe::class,
        ]);
    }
}
