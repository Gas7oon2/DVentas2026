<?php

namespace App\Form;

use App\Entity\Turno;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class AbrirTurnoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('efectivoInicial', NumberType::class, [
                'label' => 'Efectivo Inicial ($)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'min' => '0', 'placeholder' => '0.00'],
                'constraints' => [
                    new NotBlank(message: 'El efectivo inicial es obligatorio.'),
                    new GreaterThanOrEqual(
                        value: 0,
                        message: 'No puede haber valores negativos al inicio de un turno', // EXC01 CU04
                    ),
                ],
            ])
            ->add('subeInicial', NumberType::class, [
                'label' => 'Saldo SUBE Inicial ($)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'min' => '0', 'placeholder' => '0.00'],
                'constraints' => [
                    new NotBlank(message: 'El saldo SUBE inicial es obligatorio.'),
                    new GreaterThanOrEqual(
                        value: 0,
                        message: 'No puede haber valores negativos al inicio de un turno', // EXC01 CU04
                    ),
                ],
            ])
            ->add('cargaVirtualInicial', NumberType::class, [
                'label' => 'Saldo Recarga Celular Inicial ($)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'min' => '0', 'placeholder' => '0.00'],
                'constraints' => [
                    new NotBlank(message: 'El saldo de recarga celular es obligatorio.'),
                    new GreaterThanOrEqual(
                        value: 0,
                        message: 'No puede haber valores negativos al inicio de un turno', // EXC01 CU04
                    ),
                ],
            ])
            ->add('tarjetasInicial', NumberType::class, [
                'label' => 'Tarjetas SUBE Inicial (Cantidad x Precio)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'min' => '0', 'placeholder' => '0.00'],
                'constraints' => [
                    new NotBlank(message: 'El monto de tarjetas SUBE es obligatorio.'),
                    new GreaterThanOrEqual(
                        value: 0,
                        message: 'No puede haber valores negativos al inicio de un turno', // EXC01 CU04
                    ),
                ],
            ])
            ->add('nombresResponsables', TextType::class, [
                'label' => 'Nombre/s a cargo del turno',
                'attr' => ['placeholder' => 'Ej: Juan Perez, Maria Gomez'],
                'constraints' => [
                    new NotBlank(message: 'Debe ingresar el nombre de quienes inician el turno.'),
                    new Regex(
                        pattern: '/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s,]+$/',
                        message: 'Nombre/s invalido', // EXC02 CU04
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Turno::class,
        ]);
    }
}
