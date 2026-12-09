<?php

namespace App\Servicio;

use App\Entity\Turno;
use App\Repository\TurnoRepository;
use App\Repository\VentaRepository;
use App\Servicio\Interfaz\CierreTurnoServicioInterfaz;
use Doctrine\ORM\EntityManagerInterface;

class CierreTurnoServicio implements CierreTurnoServicioInterfaz
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly TurnoRepository $turnoRepository,
        private readonly VentaRepository $ventaRepository
    ) {
    }

    public function obtenerResumenCierre(Turno $turno): array
    {
        $ventasActivas = $this->ventaRepository->listarActivasPorTurno($turno);

        $ventaSube = 0.0;
        $ventaCargaVirtual = 0.0;
        $ventaTarjetas = 0.0;
        $ventaVarios = 0.0;
        $detalleTarjetas = [];

        foreach ($ventasActivas as $venta) {
            foreach ($venta->getDetalleVentas() as $detalle) {
                $subtotal = (float) $detalle->getSubTotal();
                $clasificacion = $detalle->getClasificacionReporte();

                if ($clasificacion === 'CARGA_SUBE') {
                    $ventaSube += $subtotal;
                } elseif ($clasificacion === 'CARGA_VIRTUAL') {
                    $ventaCargaVirtual += $subtotal;
                } elseif ($clasificacion === 'TARJETA') {
                    $ventaTarjetas += $subtotal;

                    $prod = $detalle->getProductoServicio();
                    $precioUnitario = (float) $detalle->getImporte();
                    $clave = $prod->getId() . '_' . $precioUnitario;

                    if (!isset($detalleTarjetas[$clave])) {
                        $detalleTarjetas[$clave] = [
                            'nombre' => $prod->getNombre(),
                            'precioUnitario' => $precioUnitario,
                            'cantidad' => 0,
                            'subtotal' => 0.0,
                        ];
                    }
                    $detalleTarjetas[$clave]['cantidad'] += (int) $detalle->getCantidad();
                    $detalleTarjetas[$clave]['subtotal'] += $subtotal;
                } else {
                    $ventaVarios += $subtotal;
                }
            }
        }

        $ventaTotal = $ventaSube + $ventaCargaVirtual + $ventaTarjetas + $ventaVarios;

        return [
            'ventasActivas' => $ventasActivas,
            'ventaSube' => $ventaSube,
            'ventaCargaVirtual' => $ventaCargaVirtual,
            'ventaTarjetas' => $ventaTarjetas,
            'detalleTarjetas' => array_values($detalleTarjetas),
            'ventaVarios' => $ventaVarios,
            'ventaTotal' => $ventaTotal,
            'tienePagoEmpleados' => $this->turnoRepository->tienePagoAEmpleados($turno),
        ];
    }

    public function cerrarTurnoDefinitivamente(Turno $turno): void
    {
        if ($turno->getEstado() !== 'ABIERTO') {
            throw new \DomainException('El turno actual ya se encuentra cerrado.');
        }

        // RN03 CU:12
        if (!$this->turnoRepository->tienePagoAEmpleados($turno)) {
            throw new \DomainException('El turno no se podrá cerrar hasta que se registre el pago a empleados de este turno.');
        }

        try {
            $turno->setEstado('CERRADO');
            $turno->setHoraCierre(new \DateTime());
            $this->em->flush();
        } catch (\Throwable) {
            // EXC01 CU:12
            throw new \RuntimeException('Error al intentar almacenar los datos, intente guardar nuevamente');
        }
    }
}