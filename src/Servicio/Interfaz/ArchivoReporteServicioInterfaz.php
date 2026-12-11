<?php

namespace App\Servicio\Interfaz;

use App\Entity\Turno;

interface ArchivoReporteServicioInterfaz
{
    /**
     * Devuelve la estructura de los 4 turnos del día (RN01) con sus totales desglosados (RN02).
     */
    public function obtenerTurnosDelDia(\DateTimeInterface $fecha): array;

    /**
     * Devuelve el detalle completo de un turno cerrado para el botón Vista (FA01 / RN02).
     */
    public function obtenerDetalleTurno(int $turnoId): array;

    /**
     * Genera el PDF consolidado, lo guarda en disco, registra ArchivoReporteGenerado (N:M) y devuelve ruta y nombre.
     * @param int[] $turnoIds
     * @return array{rutaAbsoluta: string, nombreArchivo: string}
     */
    public function generarPdfReporte(array $turnoIds): array;
}