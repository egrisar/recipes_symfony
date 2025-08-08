<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Country;
use App\Entity\Gender;
use App\Entity\Type;
use App\Entity\User;
use App\Repository\CountryRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class RegisterType extends AbstractType
{
    public function __construct(
        private readonly CountryRepository $countryRepository,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $showForm = $options['mode'] === "show";
        $editForm = $options['mode'] === "edit";
        $registerForm = $options['mode'] === "register";

        $builder
            ->add('firstname', TextType::class, [
                'label' => false,
                'attr' => [
                    'placeholder' => 'Nom de famille'
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(
                        [
                            'message' => 'Ce champ est obligatoire'
                        ]
                    )
                ],
                'disabled' => $showForm,
            ])
            ->add('lastname', TextType::class, [
                'label' => false,
                'attr' => [
                    'placeholder' => 'Prénom'
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(
                        [
                            'message' => 'Ce champ est obligatoire'
                        ]
                    )
                ],
                'disabled' => $showForm,
            ])
            ->add('gender', EntityType::class, [
                'label' => false,
                'class' => Gender::class,
                'choice_label' => 'name',
                'attr' => [
                    'class' => 'S2Simple',
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(
                        [
                            'message' => 'Ce champ est obligatoire'
                        ]
                    )
                ],
                'disabled' => $showForm,
            ])
            ->add('email', TextType::class, [
                'label' => false,
                'attr' => [
                    'placeholder' => 'Adresse email'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'L\'adresse email est obligatoire'
                    ]),
                    new Email(['message' => 'Saisissez une adresse email valide'])
                ],
                'required' => true,
                'disabled' => $showForm || $editForm,
            ])
            ->add('country', EntityType::class, [
                'label' => false,
                'class' => Country::class,
                'choice_label' => 'name',
                'attr' => [
                    'class' => 'S2Simple',
                ],
                'data' => $this->countryRepository->findOneBy(['name' => 'France']),
                'required' => true,
                'constraints' => [
                    new NotBlank(
                        [
                            'message' => 'Ce champ est obligatoire'
                        ]
                    )
                ],
                'disabled' => $showForm,
            ]);

            if ($registerForm) {
                $builder
                    ->add('password', RepeatedType::class, [
                        'type' => PasswordType::class,
                        'label' => false,
                        'invalid_message' => 'Les mots de passe ne correspondent pas.',
                        'required' => true,
                        'first_options' => [
                            'label' => false,
                            'attr' => [
                                'placeholder' => 'Mot de passe',
                                'autocomplete' => 'new-password',
                            ],
                            'constraints' => [
                                new NotBlank(
                                    [
                                        'message' => 'Le mot de passe et sa confirmation sont obligatoires'
                                    ]
                                ),
                                new length(
                                    [
                                        'min' => 8,
                                        'minMessage' => 'Le mot de passe doit contenir au moins {{ limit }} caractères.'
                                    ]
                                ),
                                new Regex(
                                    [
                                        'pattern' => '/^(?=.*\d)(?=.*[\W_]).+$/',
                                        'message' => 'Le mot de passe doit contenir au moins un chiffre et un caractère spécial.'
                                    ]
                                )
                            ]
                        ],
                        'second_options' => [
                            'label' => false,
                            'attr' => [
                                'placeholder' => 'Confirmation du mot de passe',
                                'autocomplete' => 'new-password',
                            ],
                        ],
                    ])
                ;
            }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'attr' => [
                'novalidate' => 'novalidate',
            ],
            'mode' => 'register',
        ]);
    }
}
