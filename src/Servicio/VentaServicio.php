<?php

namespace App\Servicio;

use App\Entity\DetalleVenta;
use App\Entity\MovimientoStock;
use App\Entity\Turno;
use App\Entity\Venta;
use App\Repository\MovimientoStockRepository;
use App\Repository\ProductoServicioRepository;
use App\Repository\VentaRepository;
use App\Servicio\Interfaz\VentaServicioInterfaz;
use Doctrine\ORM\EntityManagerInterface;

class VentaServicio implements VentaServicioInterfaz
{
    private const METODOS_PAGO_VALIDOS = ['Efectivo', 'Transferencia', 'Tarjeta'];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ProductoServicioRepository $productoRepository,
        private readonly VentaRepository $ventaRepository,
        private readonly MovimientoStockRepository $movimientoStockRepository
    ) {
    }

    public function prepararItemCarrito(string $codigo, float $valorCantidadOImporte, array $carritoActual): array
    {
        $codigoLimpio = trim($codigo);

        // EXC01 CU:08
        if ($codigoLimpio === '') {
            throw new \DomainException('Código no corresponde a un producto o servicio');
        }

        $productoServicio = $this->productoRepository->buscarPorCodigo($codigoLimpio);
        if ($productoServicio === null) {
            throw new \DomainException('Código no corresponde a un producto o servicio');
        }

        // EXC02 CU:08
        if ($valorCantidadOImporte <= 0) {
            throw new \DomainException('la cantidad tiene que ser mayor a 0');
        }

        // RN01 y RN02 CU:08
        if ($productoServicio->getTipo() === 'SERVICIO') {
            $importe = round($valorCantidadOImporte, 2);

            return [
                'productoId' => (int) $productoServicio->getId(),
                'codigo' => (string) $productoServicio->getCodigo(),
                'nombre' => (string) $productoServicio->getNombre(),
                'tipo' => 'SERVICIO',
                'cantidad' => null,
                'precioUnitario' => null,
                'subTotal' => $importe,
            ];
        }

        // Es PRODUCTO: la cantidad debe ser entera y no superar el stock disponible
        $cantidad = (int) $valorCantidadOImporte;
        if ($cantidad <= 0 || (float) $cantidad !== $valorCantidadOImporte) {
            throw new \DomainException('la cantidad tiene que ser mayor a 0');
        }

        $cantidadYaEnCarrito = 0;
        foreach ($carritoActual as $item) {
            if (($item['productoId'] ?? 0) === $productoServicio->getId()) {
                $cantidadYaEnCarrito += (int) ($item['cantidad'] ?? 0);
            }
        }

        $stockDisponible = (int) ($productoServicio->getCantidadActual() ?? 0);
        if (($cantidadYaEnCarrito + $cantidad) > $stockDisponible) {
            throw new \DomainException(sprintf(
                'Stock insuficiente para %s (disponible: %d).',
                $productoServicio->getNombre(),
                $stockDisponible
            ));
        }

        $precioUnitario = (float) $productoServicio->getPrecioVenta();
        $subTotal = round($precioUnitario * $cantidad, 2);

        return [
            'productoId' => (int) $productoServicio->getId(),
            'codigo' => (string) $productoServicio->getCodigo(),
            'nombre' => (string) $productoServicio->getNombre(),
            'tipo' => 'PRODUCTO',
            'cantidad' => $cantidad,
            'precioUnitario' => $precioUnitario,
            'subTotal' => $subTotal,
        ];
    }

    public function confirmarVenta(Turno $turno, array $itemsCarrito, string $metodoPago): Venta
    {
        if ($turno->getEstado() !== 'ABIERTO') {
            throw new \DomainException('No hay un turno abierto para registrar la venta.');
        }

        if (count($itemsCarrito) === 0) {
            throw new \DomainException('Debe agregar al menos un producto o servicio antes de generar el ticket.');
        }

        if (!in_array($metodoPago, self::METODOS_PAGO_VALIDOS, true)) {
            throw new \DomainException('Método de pago no válido.');
        }

        return $this->em->wrapInTransaction(function () use ($turno, $itemsCarrito, $metodoPago): Venta {
            $ahora = new \DateTime();
            $venta = new Venta();
            $venta->setTurno($turno);
            $venta->setFechaHora($ahora);
            $venta->setMetodoPago($metodoPago);
            $venta->setEstado('ACTIVA');

            $totalAcumulado = 0.0;

            foreach ($itemsCarrito as $item) {
                $productoServicio = $this->productoRepository->find($item['productoId']);
                if ($productoServicio === null || !$productoServicio->isActivo()) {
                    throw new \DomainException('Uno de los productos ya no está disponible.');
                }

                $detalle = new DetalleVenta();
                $detalle->setProductoServicio($productoServicio);

                if ($productoServicio->getTipo() === 'SERVICIO') {
                    $importe = round((float) $item['subTotal'], 2);
                    $detalle->setCantidad(null);
                    $detalle->setImporte(number_format($importe, 2, '.', ''));
                    $detalle->setSubTotal(number_format($importe, 2, '.', ''));
                    $detalle->setPrecioCompraHistorico(null);
                    $detalle->setClasificacionReporte($this->determinarClasificacionServicio((string) $productoServicio->getNombre()));

                    $venta->addDetalleVenta($detalle);
                    $this->em->persist($detalle);

                    $totalAcumulado += $importe;
                } else {
                    $cantidad = (int) $item['cantidad'];
                    $stockActual = (int) ($productoServicio->getCantidadActual() ?? 0);

                    if ($cantidad <= 0 || $cantidad > $stockActual) {
                        throw new \DomainException(sprintf(
                            'Stock insuficiente para %s (disponible: %d).',
                            $productoServicio->getNombre(),
                            $stockActual
                        ));
                    }

                    $precioUnitario = (float) $productoServicio->getPrecioVenta();
                    $subTotal = round($precioUnitario * $cantidad, 2);

                    $detalle->setCantidad($cantidad);
                    $detalle->setImporte(number_format($precioUnitario, 2, '.', ''));
                    $detalle->setSubTotal(number_format($subTotal, 2, '.', ''));
                    $detalle->setPrecioCompraHistorico($productoServicio->getPrecioCompra());

                    $nombreCategoria = mb_strtoupper((string) $productoServicio->getCategoria()?->getNombre());
                    $clasificacion = str_contains($nombreCategoria, 'TARJETA') ? 'TARJETA' : 'PRODUCTO';
                    $detalle->setClasificacionReporte($clasificacion);

                    $venta->addDetalleVenta($detalle);
                    $this->em->persist($detalle);

                    // Descuenta stock del producto (post-condición CU:08)
                    $productoServicio->setCantidadActual($stockActual - $cantidad);

                    // Registra salida por venta en MovimientoStock
                    $movimiento = new MovimientoStock();
                    $movimiento->setProductoServicio($productoServicio);
                    $movimiento->setTurno($turno);
                    $movimiento->setDetalleVenta($detalle);
                    $movimiento->setTipoMovimiento('Salida por venta');
                    $movimiento->setObservacion(sprintf('Venta de %d unidad(es)', $cantidad));
                    $movimiento->setFechaHora($ahora);
                    $this->em->persist($movimiento);

                    $totalAcumulado += $subTotal;
                }
            }

            $venta->setTotalVenta(number_format($totalAcumulado, 2, '.', ''));
            $this->em->persist($venta);

            return $venta;
        });
    }

    public function anularVenta(Venta $venta, Turno $turno): void
    {
        if ($venta->getTurno()?->getId() !== $turno->getId()) {
            throw new \DomainException('La venta no pertenece al turno actual.');
        }

        if ($venta->getEstado() === 'ANULADA') {
            throw new \DomainException('La venta ya se encuentra anulada.');
        }

        $this->em->wrapInTransaction(function () use ($venta): void {
            foreach ($venta->getDetalleVentas() as $detalle) {
                $productoServicio = $detalle->getProductoServicio();
                if ($productoServicio !== null && $productoServicio->getTipo() === 'PRODUCTO') {
                    $cantidadDevuelta = (int) ($detalle->getCantidad() ?? 0);
                    $stockActual = (int) ($productoServicio->getCantidadActual() ?? 0);
                    $productoServicio->setCantidadActual($stockActual + $cantidadDevuelta);

                    $movimiento = $this->movimientoStockRepository->buscarPorDetalleVenta($detalle);
                    if ($movimiento !== null) {
                        $this->em->remove($movimiento);
                    }
                }
            }

            $venta->setEstado('ANULADA');
            $venta->setFechaAnulacion(new \DateTime());
        });
    }

    public function listarVentasActivasDelTurno(Turno $turno): array
    {
        return $this->ventaRepository->listarActivasPorTurno($turno);
    }

    private function determinarClasificacionServicio(string $nombreServicio): string
    {
        $nombreMayus = mb_strtoupper($nombreServicio);
        if (str_contains($nombreMayus, 'SUBE')) {
            return 'CARGA_SUBE';
        }

        return 'CARGA_VIRTUAL';
    }
}