<?php

declare(strict_types=1);

namespace App\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;

class RepreatedTypeExtension extends AbstractTypeExtension
{
    public function finishView(FormView $view, FormInterface $form, array $options): void
    {
        if (!isset($view->children['first'], $view->children['second'])) {
            return;
        }

        $firstField = $view->children['first'];
        $secondField = $view->children['second'];

        $secondField->vars['errors'] = $firstField->vars['errors'];
        $secondField->vars['valid'] = $firstField->vars['valid'];
        $firstField->vars['errors'] = [];

        if ($secondField->vars['errors']->count() > 0) {
            foreach ([$firstField, $secondField] as $field) {
                $existingClass = $field->vars['attr']['class'] ?? '';
                $field->vars['attr']['class'] = trim($existingClass . ' error-border');
            }
        }
    }



//    public function finishView(FormView $view, FormInterface $form, array $options): void
//    {
//        $view->children['second']->vars['errors'] = $view->children['first']->vars['errors'];
//        $view->children['second']->vars['valid'] = $view->children['first']->vars['valid'];
//        $view->children['first']->vars['errors'] = false;
//
//        if (count($view->children['second']->vars['errors']) > 0){
//            $existingClass = $view->children['second']->vars['attr']['class'] ?? '';
//            $view->children['second']->vars['attr']['class'] = trim($existingClass . ' error-border');
//
//            $existingClass = $view->children['first']->vars['attr']['class'] ?? '';
//            $view->children['first']->vars['attr']['class'] = trim($existingClass . ' error-border');
//        }
//    }

    public static function getExtendedTypes(): iterable
    {
        return [RepeatedType::class];
    }
}
