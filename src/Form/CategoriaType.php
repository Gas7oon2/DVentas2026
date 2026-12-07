<?php

namespace App\Form;

use App\Entity\Categoria;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class CategoriaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre', TextType::class, [
                'label' => 'Nombre de la categoría',
                'attr' => ['placeholder' => 'Ej: Bebidas, Golosinas, Cigarrillos'],
                'constraints' => [
                    new NotBlank(message: 'No se puede guardar la categoría sin nombre'), // EXC01 CU:11
                    new Regex(
                        pattern: '/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/',
                        message: 'El nombre de la categoría debe contener solo letras.', // RN01 CU:11
                    ),
                ],
            ])
            ->add('descripcion', TextareaType::class, [
                'label' => 'Descripción (opcional)',
                'required' => false,
                'attr' => ['rows' => 3, 'placeholder' => 'Breve descripción de la categoría...'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Categoria::class,
        ]);
    }
}
