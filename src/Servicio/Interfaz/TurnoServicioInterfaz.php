<?php

namespace App\Servicio\Interfaz;

use App\Entity\Turno;
use App\Entity\Usuario;

interface TurnoServicioInterfaz
{
    public function obtenerTurnoEnCurso(): ?Turno;

    public function abrirTurnoConSaldosIniciales(Turno $turno, Usuario $usuario): Turno;

    public function editarSaldosIniciales(Turno $turno): Turno;

    public function puedeEditarCabecera(Turno $turno): bool;
}
