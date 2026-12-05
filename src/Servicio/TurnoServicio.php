<?php

namespace App\Servicio;

use App\Entity\Turno;
use App\Entity\Usuario;
use App\Repository\TurnoRepository;
use App\Servicio\Interfaz\TurnoServicioInterfaz;

class TurnoServicio implements TurnoServicioInterfaz
{
    public function __construct(
        private readonly TurnoRepository $turnoRepository
    ) {
    }

    public function obtenerTurnoEnCurso(): ?Turno
    {
        return $this->turnoRepository->buscarTurnoEnCurso();
    }

    public function abrirTurnoConSaldosIniciales(Turno $turno, Usuario $usuario): Turno
    {
        // RN01 y EXC01 (CU03): No se podrá iniciar un nuevo turno mientras haya uno en curso
        if ($this->turnoRepository->buscarTurnoEnCurso() !== null) {
            throw new \DomainException('Hay un turno en curso');
        }

        $this->validarReglasSaldosIniciales($turno);

        // RN02 (CU03): Fecha y hora establecidas por el sistema
        $ahora = new \DateTime();
        $turnosHoy = $this->turnoRepository->contarTurnosPorFecha($ahora);

        if ($turnosHoy >= 4) {
            throw new \DomainException('Ya se alcanzó el máximo de 4 turnos permitidos para el día de hoy.');
        }

        $turno->setFecha($ahora);
        $turno->setHoraApertura($ahora);
        $turno->setNumeroTurno($turnosHoy + 1);
        $turno->setEstado('ABIERTO');
        $turno->setUsuario($usuario);

        $this->turnoRepository->guardar($turno);

        return $turno;
    }

    public function editarSaldosIniciales(Turno $turno): Turno
    {
        // RN07 (CU04): Solo se puede corregir la cabecera si no se efectuó ninguna venta
        if (!$this->puedeEditarCabecera($turno)) {
            throw new \DomainException('No se puede editar la cabecera porque ya se efectuaron ventas en este turno.');
        }

        $this->validarReglasSaldosIniciales($turno);

        $this->turnoRepository->guardar($turno);

        return $turno;
    }

    public function puedeEditarCabecera(Turno $turno): bool
    {
        if ($turno->getEstado() !== 'ABIERTO') {
            return false;
        }

        return !$this->turnoRepository->tieneVentasRegistradas($turno);
    }

    private function validarReglasSaldosIniciales(Turno $turno): void
    {
        // RN01 y EXC01 (CU04): Los importes deben ser mayores o iguales a 0
        $importes = [
            $turno->getEfectivoInicial(),
            $turno->getSubeInicial(),
            $turno->getCargaVirtualInicial(),
            $turno->getTarjetasInicial(),
        ];

        foreach ($importes as $importe) {
            if ($importe === null || (float) $importe < 0) {
                throw new \DomainException('No puede haber valores negativos al inicio de un turno');
            }
        }

        // RN06 y EXC02 (CU04): Solo letras (y espacios/comas para múltiples responsables)
        $nombres = trim((string) $turno->getNombresResponsables());
        if ($nombres === '' || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s,]+$/', $nombres)) {
            throw new \DomainException('Nombre/s invalido');
        }
    }
}
