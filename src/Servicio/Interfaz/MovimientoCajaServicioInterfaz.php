<?php

namespace App\Servicio\Interfaz;

use App\Entity\EgresoCaja;
use App\Entity\IngresoExterno;
use App\Entity\Turno;
use Symfony\Component\HttpFoundation\File\UploadedFile;

interface MovimientoCajaServicioInterfaz
{
    public function registrarEgreso(EgresoCaja $egreso, Turno $turno, ?UploadedFile $facturaArchivo = null): EgresoCaja;

    public function eliminarFacturaDeEgreso(EgresoCaja $egreso): void;

    public function registrarIngresoExterno(IngresoExterno $ingreso, Turno $turno): IngresoExterno;

    public function eliminarIngresoExterno(IngresoExterno $ingreso, Turno $turno): void;

    /**
     * @return EgresoCaja[]
     */
    public function listarEgresosDelTurno(Turno $turno): array;

    /**
     * @return IngresoExterno[]
     */
    public function listarIngresosDelTurno(Turno $turno): array;

    public function eliminarEgreso(EgresoCaja $egreso, Turno $turno): void;

}
