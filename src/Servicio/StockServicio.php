<?php

namespace App\Servicio;

use App\Entity\Categoria;
use App\Entity\MovimientoStock;
use App\Entity\ProductoServicio;
use App\Entity\Turno;
use App\Repository\CategoriaRepository;
use App\Repository\MovimientoStockRepository;
use App\Servicio\Interfaz\StockServicioInterfaz;
use Doctrine\ORM\EntityManagerInterface;

class StockServicio implements StockServicioInterfaz
{
    public const MOTIVOS_SALIDA_MANUAL = [
        'Salida por error de carga',
        'Salida por vencimiento',
        'Salida por ruptura',
        'Salida por consumo',
    ];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CategoriaRepository $categoriaRepository,
        private readonly MovimientoStockRepository $movimientoStockRepository
    ) {
    }

    public function obtenerCategoriasConProductos(): array
    {
        return $this->categoriaRepository->listarActivasConProductos();
    }

    public function listarMovimientosDelTurno(Turno $turno): array
    {
        return $this->movimientoStockRepository->listarPorTurno($turno);
    }

    public function agregarStock(ProductoServicio $producto, int $cantidad, Turno $turno, ?string $observacion = null): void
    {
        if ($producto->getTipo() !== 'PRODUCTO' || !$producto->isActivo()) {
            throw new \DomainException('El producto seleccionado no está disponible.');
        }

        // EXC01 CU:09
        if ($cantidad <= 0) {
            throw new \DomainException('la cantidad no corresponde');
        }

        $this->em->wrapInTransaction(function () use ($producto, $cantidad, $turno, $observacion): void {
            $stockActual = (int) ($producto->getCantidadActual() ?? 0);
            $producto->setCantidadActual($stockActual + $cantidad);

            $movimiento = new MovimientoStock();
            $movimiento->setProductoServicio($producto);
            $movimiento->setTurno($turno);
            $movimiento->setTipoMovimiento('Entrada de unidades');
            $movimiento->setObservacion($this->armarObservacion($cantidad, $observacion));
            $movimiento->setFechaHora(new \DateTime());

            $this->em->persist($movimiento);
        });
    }

    public function quitarStock(ProductoServicio $producto, int $cantidad, string $motivo, Turno $turno, ?string $observacion = null): void
    {
        if ($producto->getTipo() !== 'PRODUCTO' || !$producto->isActivo()) {
            throw new \DomainException('El producto seleccionado no está disponible.');
        }

        // EXC01 CU:09
        if ($cantidad <= 0) {
            throw new \DomainException('la cantidad no corresponde');
        }

        if (!in_array($motivo, self::MOTIVOS_SALIDA_MANUAL, true)) {
            throw new \DomainException('Debe seleccionar un motivo válido de salida.');
        }

        $stockActual = (int) ($producto->getCantidadActual() ?? 0);
        if ($cantidad > $stockActual) {
            throw new \DomainException(sprintf('No puede quitar %d unidades porque el stock disponible es %d.', $cantidad, $stockActual));
        }

        $this->em->wrapInTransaction(function () use ($producto, $cantidad, $motivo, $turno, $observacion, $stockActual): void {
            $producto->setCantidadActual($stockActual - $cantidad);

            $movimiento = new MovimientoStock();
            $movimiento->setProductoServicio($producto);
            $movimiento->setTurno($turno);
            $movimiento->setTipoMovimiento($motivo);
            $movimiento->setObservacion($this->armarObservacion($cantidad, $observacion));
            $movimiento->setFechaHora(new \DateTime());

            $this->em->persist($movimiento);
        });
    }

    public function actualizarPrecios(ProductoServicio $producto, float $precioCompra, float $precioVenta): void
    {
        if ($producto->getTipo() !== 'PRODUCTO' || !$producto->isActivo()) {
            throw new \DomainException('El producto seleccionado no está disponible.');
        }

        // EXC02 CU:09
        if ($precioCompra <= 0 || $precioVenta <= 0) {
            throw new \DomainException('El importe para el precio nuevo, No corresponde');
        }

        // EXC05 CU:09
        if ($precioCompra > $precioVenta) {
            throw new \DomainException('El precio de compra nunca debe ser mayor al de venta al público');
        }

        $producto->setPrecioCompra(number_format($precioCompra, 2, '.', ''));
        $producto->setPrecioVenta(number_format($precioVenta, 2, '.', ''));
        $this->em->flush();
    }

    public function eliminarProducto(ProductoServicio $producto): void
    {
        // RN08 / EXC03 CU:09
        if ((int) ($producto->getCantidadActual() ?? 0) > 0) {
            throw new \DomainException('Este producto posee stock disponible, no se puede eliminar, hasta que este en 0 su cantidad');
        }

        $producto->setActivo(false);
        $this->em->flush();
    }

    public function eliminarCategoria(Categoria $categoria): void
    {
        // RN09 / EXC04 CU:09
        if ($this->categoriaRepository->tieneProductosConStock($categoria)) {
            throw new \DomainException('La categoría no puede ser eliminada porque algunos productos tienen un stock disponible');
        }

        $this->em->wrapInTransaction(function () use ($categoria): void {
            foreach ($categoria->getProductoServicios() as $producto) {
                if ($producto->isActivo()) {
                    $producto->setActivo(false);
                }
            }
            $categoria->setActivo(false);
        });
    }

    private function armarObservacion(int $cantidad, ?string $observacion): string
    {
        $detalle = sprintf('%d unidad(es)', $cantidad);
        $extra = trim((string) $observacion);

        return $extra !== '' ? $detalle . ' — ' . $extra : $detalle;
    }
}