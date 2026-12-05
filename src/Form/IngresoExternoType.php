<?php

namespace App\Form;

use App\Entity\IngresoExterno;
use App\Entity\TipoIngreso;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\NotBlank;

class IngresoExternoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tipoIngreso', EntityType::class, [
                'class' => TipoIngreso::class,
                'choice_label' => 'nombre',
                'label' => 'Tipo de Ingreso',
                'placeholder' => 'Seleccione Sube, Carga Virtual o Efectivo...',
                'constraints' => [
                    new NotBlank(message: 'Debe seleccionar un tipo de ingreso.'),
                ],
            ])
            ->add('importe', NumberType::class, [
                'label' => 'Importe ($)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'min' => '0.01', 'placeholder' => '0.00'],
                'constraints' => [
                    new NotBlank(message: 'El importe es obligatorio.'),
                    new GreaterThan(
                        value: 0,
                        message: 'Importe no permitido', // EXC01 CU:07
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => IngresoExterno::class,
        ]);
    }
}
