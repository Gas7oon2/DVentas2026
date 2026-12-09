<?php

namespace App\Servicio\Interfaz;

use App\Entity\Turno;

interface CierreTurnoServicioInterfaz
{
    /**
     * Calcula los totales desglosados del turno (RN01, RN02) y verifica si tiene pago a empleados (RN03).
     *
     * @return array{
     *     ventasActivas: array,
     *     ventaSube: float,
     *     ventaCargaVirtual: float,
     *     ventaTarjetas: float,
     *     detalleTarjetas: array<int, array{nombre: string, precioUnitario: float, cantidad: int, subtotal: float}>,
     *     ventaVarios: float,
     *     ventaTotal: float,
     *     tienePagoEmpleados: bool
     * }
     */
    public function obtenerResumenCierre(Turno $turno): array;

    public function cerrarTurnoDefinitivamente(Turno $turno): void;
}