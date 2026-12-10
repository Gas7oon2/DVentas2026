<?php

namespace App\Servicio;

use App\Repository\DetalleVentaRepository;
use App\Repository\MovimientoStockRepository;
use App\Servicio\Interfaz\ReporteServicioInterfaz;

class ReporteServicio implements ReporteServicioInterfaz
{
    private const MAPA_MOTIVOS_STOCK = [
        'VENCIMIENTO' => 'Salida por vencimiento',
        'RUPTURA' => 'Salida por ruptura',
        'CONSUMICION' => 'Salida por consumo',
        'ERROR_CARGA' => 'Salida por error de carga',
    ];

    public function __construct(
        private readonly DetalleVentaRepository $detalleVentaRepository,
        private readonly MovimientoStockRepository $movimientoStockRepository
    ) {
    }

    public function generarReporte(
        string $desdeStr,
        string $hastaStr,
        string $tipoReporte,
        ?string $nombreProducto = null,
        ?int $categoriaId = null,
        ?string $tipoMovimiento = null
    ): array {
        if ($desdeStr === '' || $hastaStr === '') {
            throw new \DomainException('Debe seleccionar las fechas Desde y Hasta.');
        }

        $desde = new \DateTime($desdeStr . ' 00:00:00');
        $hasta = new \DateTime($hastaStr . ' 23:59:59');

        // EXC01 CU:13
        if ($desde > $hasta) {
            throw new \DomainException('Revise la fecha, coloque la correspondiente.');
        }

        // RN08 CU:13: Máximo 30 días
        $diasDiferencia = (int) $desde->diff($hasta)->days;
        $hoy = new \DateTime('today');
        $diasHaciaAtras = (int) $desde->diff($hoy)->days;

        if ($diasDiferencia > 30 || ($desde < $hoy && $diasHaciaAtras > 30)) {
            throw new \DomainException('Lo máximo a consultar en tiempo atrás o rango de un reporte son 30 días.');
        }

        // FA02 / RN01 / RN02 / RN06: Totales directos sin filtros adicionales
        if (in_array($tipoReporte, ['SUBE', 'CARGA_VIRTUAL', 'TOTAL_VENTA_VARIOS'], true)) {
            $clasificaciones = match ($tipoReporte) {
                'SUBE' => ['CARGA_SUBE'],
                'CARGA_VIRTUAL' => ['CARGA_VIRTUAL'],
                'TOTAL_VENTA_VARIOS' => ['PRODUCTO', 'TARJETA'],
            };

            $detalles = $this->detalleVentaRepository->buscarPorRangoYClasificacion($desde, $hasta, $clasificaciones);
            $totalMonetario = 0.0;
            foreach ($detalles as $d) {
                $totalMonetario += (float) $d->getSubTotal();
            }

            $etiqueta = match ($tipoReporte) {
                'SUBE' => 'Total Venta SUBE',
                'CARGA_VIRTUAL' => 'Total Venta Carga Virtual',
                'TOTAL_VENTA_VARIOS' => 'Total Venta Varios (Productos y Tarjetas)',
            };

            return [
                'modo' => 'TOTAL_SIMPLE',
                'etiqueta' => $etiqueta,
                'cantidadOperaciones' => count($detalles),
                'totalMonetario' => $totalMonetario,
                'filas' => [],
            ];
        }

        // RN03 (Producto), RN04 (Categoría), RN05 (Varios) con menú de movimientos (RN07)
        $filtroCat = ($tipoReporte === 'CATEGORIA') ? $categoriaId : null;
        $filtroProd = ($tipoReporte === 'PRODUCTO') ? $nombreProducto : null;

        if ($tipoReporte === 'PRODUCTO' && trim((string) $filtroProd) === '') {
            throw new \DomainException('Ingrese el nombre del producto que desea buscar.');
        }

        if ($tipoReporte === 'CATEGORIA' && ($filtroCat === null || $filtroCat <= 0)) {
            throw new \DomainException('Seleccione una categoría para consultar.');
        }

        $mov = $tipoMovimiento ?: 'VENTA_PESOS';

        // Opción 1 y 2 del menú RN07: Venta al público en pesos o Ganancias netas (RN09)
        if (in_array($mov, ['VENTA_PESOS', 'GANANCIAS_NETAS'], true)) {
            $detalles = $this->detalleVentaRepository->buscarPorRangoYClasificacion(
                $desde,
                $hasta,
                ['PRODUCTO', 'TARJETA'],
                $filtroCat,
                $filtroProd
            );

            $agrupado = [];
            $totalGeneral = 0.0;

            foreach ($detalles as $d) {
                $prod = $d->getProductoServicio();
                $idProd = $prod->getId();
                $cant = (int) ($d->getCantidad() ?? 0);
                $ventaPesos = (float) $d->getSubTotal();
                $precioVentaUnit = (float) $d->getImporte();
                $precioCompraUnit = (float) ($d->getPrecioCompraHistorico() ?? $prod->getPrecioCompra() ?? 0);

                // RN09: cantidad * (precio venta - precio compra proveedor)
                $gananciaNeta = ($precioVentaUnit - $precioCompraUnit) * $cant;
                $valorFila = ($mov === 'GANANCIAS_NETAS') ? $gananciaNeta : $ventaPesos;

                if (!isset($agrupado[$idProd])) {
                    $agrupado[$idProd] = [
                        'codigo' => $prod->getCodigo(),
                        'nombre' => $prod->getNombre(),
                        'categoria' => $prod->getCategoria()?->getNombre() ?? 'Sin categoría',
                        'cantidadTotal' => 0,
                        'ventaTotal' => 0.0,
                        'gananciaTotal' => 0.0,
                    ];
                }

                $agrupado[$idProd]['cantidadTotal'] += $cant;
                $agrupado[$idProd]['ventaTotal'] += $ventaPesos;
                $agrupado[$idProd]['gananciaTotal'] += $gananciaNeta;
                $totalGeneral += $valorFila;
            }

            return [
                'modo' => $mov,
                'etiqueta' => $mov === 'GANANCIAS_NETAS' ? 'Ganancias Netas' : 'Venta al Público en Pesos',
                'cantidadOperaciones' => count($detalles),
                'totalMonetario' => $totalGeneral,
                'filas' => array_values($agrupado),
            ];
        }

        // Opciones 3 a 6 del menú RN07: Salidas por Vencimiento, Ruptura, Consumición, Error de Carga
        $tipoMovBd = self::MAPA_MOTIVOS_STOCK[$mov] ?? 'Salida por vencimiento';
        $movimientos = $this->movimientoStockRepository->buscarSalidasPorRangoYMotivo(
            $desde,
            $hasta,
            $tipoMovBd,
            $filtroCat,
            $filtroProd
        );

        $filas = [];
        $totalUnidades = 0;

        foreach ($movimientos as $m) {
            $unidades = $this->extraerUnidadesDeObservacion((string) $m->getObservacion());
            $totalUnidades += $unidades;

            $filas[] = [
                'fechaHora' => $m->getFechaHora(),
                'codigo' => $m->getProductoServicio()->getCodigo(),
                'nombre' => $m->getProductoServicio()->getNombre(),
                'categoria' => $m->getProductoServicio()->getCategoria()?->getNombre() ?? 'Sin categoría',
                'unidades' => $unidades,
                'observacion' => $m->getObservacion(),
            ];
        }

        return [
            'modo' => 'MOVIMIENTO_STOCK',
            'etiqueta' => $tipoMovBd,
            'cantidadOperaciones' => count($movimientos),
            'totalUnidades' => $totalUnidades,
            'filas' => $filas,
        ];
    }

    private function extraerUnidadesDeObservacion(string $observacion): int
    {
        if (preg_match('/(\d+)\s*unidad/i', $observacion, $matches)) {
            return (int) $matches[1];
        }
        return 0;
    }
}