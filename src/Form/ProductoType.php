<?php

namespace App\Form;

use App\Entity\Categoria;
use App\Entity\ProductoServicio;
use App\Repository\CategoriaRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class ProductoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre', TextType::class, [
                'label' => 'Nombre del producto',
                'attr' => ['placeholder' => 'Ej: Coca Cola, Alfajor Jorgito'],
                'constraints' => [
                    new NotBlank(message: 'El nombre no corresponde, intente de nuevo'), // EXC01 CU:10
                    new Regex(
                        pattern: '/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s]+$/',
                        message: 'El nombre no corresponde, intente de nuevo', // RN01 / EXC01 CU:10
                    ),
                ],
            ])
            ->add('categoria', EntityType::class, [
                'class' => Categoria::class,
                'choice_label' => 'nombre',
                'query_builder' => fn(CategoriaRepository $repo) => $repo->createQueryBuilder('c')
                    ->andWhere('c.activo = :activo')
                    ->setParameter('activo', true)
                    ->orderBy('c.nombre', 'ASC'),
                'label' => 'Categoría',
                'placeholder' => 'Seleccione una categoría...',
                'constraints' => [
                    new NotBlank(message: 'Debe seleccionar una categoría para el producto.'), // RN05 CU:10
                ],
            ])
            ->add('codigo', TextType::class, [
                'label' => 'Código numérico',
                'attr' => ['placeholder' => 'Ej: 7790895000997'],
                'constraints' => [
                    new NotBlank(message: 'El código es obligatorio.'),
                    new Regex(
                        pattern: '/^\d+$/',
                        message: 'El código del producto debe ser numérico.', // RN03 CU:10
                    ),
                ],
            ])
            ->add('precioCompra', NumberType::class, [
                'label' => 'Precio de compra ($)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'min' => '50', 'placeholder' => '50.00'],
                'constraints' => [
                    new NotBlank(message: 'El precio de compra es obligatorio.'),
                    new GreaterThanOrEqual(
                        value: 50,
                        message: 'El precio debe ser mayor a 50 pesos', // EXC02 CU:10
                    ),
                ],
            ])
            ->add('precioVenta', NumberType::class, [
                'label' => 'Precio de venta al público ($)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'min' => '0.01', 'placeholder' => '0.00'],
                'constraints' => [
                    new NotBlank(message: 'El precio de venta es obligatorio.'),
                    new GreaterThanOrEqual(
                        value: 0,
                        message: 'El precio de venta debe ser numérico válido.', // RN06 CU:10
                    ),
                ],
            ])
            ->add('cantidadActual', IntegerType::class, [
                'label' => 'Stock inicial disponible',
                'attr' => ['min' => '0', 'placeholder' => '0'],
                'constraints' => [
                    new NotBlank(message: 'El stock inicial es obligatorio.'),
                    new GreaterThanOrEqual(
                        value: 0,
                        message: 'La cantidad de inicialización debe ser mayor a 0', // EXC04 CU:10
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProductoServicio::class,
        ]);
    }
}
