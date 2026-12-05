<?php

namespace App\Form;

use App\Entity\EgresoCaja;
use App\Entity\TipoEgreso;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class EgresoCajaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tipoEgreso', EntityType::class, [
                'class' => TipoEgreso::class,
                'choice_label' => 'nombre',
                'choice_attr' => fn(TipoEgreso $tipo) => [
                    'data-requiere-factura' => $tipo->isRequiereFactura() ? '1' : '0',
                ],
                'label' => 'Tipo de Egreso',
                'placeholder' => 'Seleccione una opción...',
                'constraints' => [
                    new NotBlank(message: 'Debe seleccionar un tipo de egreso.'),
                ],
            ])
            ->add('nombreDestinatario', TextType::class, [
                'label' => 'Nombre (Proveedor / Empleado / Motivo)',
                'attr' => ['placeholder' => 'Solo letras y espacios'],
                'constraints' => [
                    new NotBlank(message: 'El nombre es obligatorio.'),
                    new Regex(
                        pattern: '/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/',
                        message: 'El nombre es invalido', // EXC03 CU:05
                    ),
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
                        message: 'El importe debe ser mayor a 0', // EXC01 CU:05
                    ),
                ],
            ])
            ->add('facturaArchivo', FileType::class, [
                'label' => 'Foto o archivo de Factura (obligatorio para Pago a proveedor)',
                'mapped' => false,
                'required' => false,
                'attr' => ['accept' => 'image/*,.pdf'],
                'constraints' => [
                    new File(
                        maxSize: '5M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'],
                        mimeTypesMessage: 'Formato no válido. Suba una imagen (JPG, PNG, WEBP) o PDF.',
                    ),
                ],
            ])
            ->add('nota', TextType::class, [
                'label' => 'Nota opcional',
                'required' => false,
                'attr' => ['placeholder' => 'Observación breve (opcional)'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EgresoCaja::class,
        ]);
    }
}
