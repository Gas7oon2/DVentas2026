<?php

namespace App\Form;

use App\Entity\Usuario;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class RegistroUsuarioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Usuario (E-mail)',
                'constraints' => [
                    new Assert\NotBlank(message: 'El e-mail es obligatorio.'),
                    new Assert\Email(message: 'El formato debe ser un e-mail válido.'),
                ],
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Contraseña',
                'mapped' => false,
                'constraints' => [
                    new Assert\NotBlank(message: 'La contraseña es obligatoria.'),
                    new Assert\Regex(
                        pattern: '/^[a-zA-Z0-9]+$/',
                        message: 'La contraseña debe tener formato alfanumérico.'
                    ),
                ],
            ])
            ->add('nombre', TextType::class, [
                'label' => 'Nombre',
                'constraints' => [
                    new Assert\NotBlank(message: 'El nombre es obligatorio.'),
                    new Assert\Regex(
                        pattern: '/^[\p{L}\s]+$/u',
                        message: 'El nombre solo debe contener letras.'
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Usuario::class,
        ]);
    }
}