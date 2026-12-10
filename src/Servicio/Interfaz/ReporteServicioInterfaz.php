<?php

namespace App\Servicio\Interfaz;

interface ReporteServicioInterfaz
{
    /**
     * Ejecuta la consulta de CU:13 validando fechas (RN08, EXC01) y calculando totales/ganancias (RN01..RN09).
     */
    public function generarReporte(
        string $desdeStr,
        string $hastaStr,
        string $tipoReporte,
        ?string $nombreProducto = null,
        ?int $categoriaId = null,
        ?string $tipoMovimiento = null
    ): array;
}