<?php

namespace App\Servicio;

use App\Entity\EgresoCaja;
use App\Entity\IngresoExterno;
use App\Entity\Turno;
use App\Repository\EgresoCajaRepository;
use App\Repository\IngresoExternoRepository;
use App\Servicio\Interfaz\MovimientoCajaServicioInterfaz;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class MovimientoCajaServicio implements MovimientoCajaServicioInterfaz
{
    public function __construct(
        private readonly EgresoCajaRepository $egresoRepository,
        private readonly IngresoExternoRepository $ingresoRepository,
        #[Autowire('%kernel.project_dir%/public/uploads/facturas')]
        private readonly string $directorioFacturas
    ) {
    }

    public function registrarEgreso(EgresoCaja $egreso, Turno $turno, ?UploadedFile $facturaArchivo = null): EgresoCaja
    {
        if ($turno->getEstado() !== 'ABIERTO') {
            throw new \DomainException('No hay un turno abierto para registrar el egreso.');
        }

        // EXC01 CU:05
        if ((float) $egreso->getImporte() <= 0) {
            throw new \DomainException('El importe debe ser mayor a 0');
        }

        // EXC03 CU:05
        $nombre = trim((string) $egreso->getNombreDestinatario());
        if ($nombre === '' || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/', $nombre)) {
            throw new \DomainException('El nombre es invalido');
        }

        $tipoEgreso = $egreso->getTipoEgreso();
        if ($tipoEgreso === null) {
            throw new \DomainException('Debe seleccionar un tipo de egreso.');
        }

        // CU:06 RN01: Si requiere factura (Pago a proveedor), es obligatoria
        if ($tipoEgreso->isRequiereFactura()) {
            if ($facturaArchivo === null) {
                throw new \DomainException('Debe adjuntar la factura para este tipo de egreso.');
            }
            $rutaRelativa = $this->guardarArchivoFactura($facturaArchivo);
            $egreso->setUrlFacturaFoto($rutaRelativa);
        } elseif ($facturaArchivo !== null) {
            $rutaRelativa = $this->guardarArchivoFactura($facturaArchivo);
            $egreso->setUrlFacturaFoto($rutaRelativa);
        }

        $egreso->setTurno($turno);
        $egreso->setFechaHora(new \DateTime());

        $this->egresoRepository->guardar($egreso);

        return $egreso;
    }

    public function eliminarFacturaDeEgreso(EgresoCaja $egreso): void
    {
        $url = $egreso->getUrlFacturaFoto();
        if ($url !== null) {
            $rutaFisica = $this->directorioFacturas . '/' . basename($url);
            if (is_file($rutaFisica)) {
                @unlink($rutaFisica);
            }
            $egreso->setUrlFacturaFoto(null);
            $this->egresoRepository->guardar($egreso);
        }
    }

    public function registrarIngresoExterno(IngresoExterno $ingreso, Turno $turno): IngresoExterno
    {
        if ($turno->getEstado() !== 'ABIERTO') {
            throw new \DomainException('No hay un turno abierto para registrar el ingreso.');
        }

        // EXC01 CU:07
        if ((float) $ingreso->getImporte() <= 0) {
            throw new \DomainException('Importe no permitido');
        }

        if ($ingreso->getTipoIngreso() === null) {
            throw new \DomainException('Debe seleccionar un tipo de ingreso.');
        }

        $ingreso->setTurno($turno);
        $ingreso->setFechaHora(new \DateTime());

        $this->ingresoRepository->guardar($ingreso);

        return $ingreso;
    }

    public function eliminarIngresoExterno(IngresoExterno $ingreso, Turno $turno): void
    {
        if ($ingreso->getTurno()?->getId() !== $turno->getId()) {
            throw new \DomainException('El ingreso no pertenece al turno actual.');
        }

        $this->ingresoRepository->eliminar($ingreso);
    }

    public function listarEgresosDelTurno(Turno $turno): array
    {
        return $this->egresoRepository->listarPorTurno($turno);
    }

    public function listarIngresosDelTurno(Turno $turno): array
    {
        return $this->ingresoRepository->listarPorTurno($turno);
    }

    private function guardarArchivoFactura(UploadedFile $archivo): string
    {
        try {
            if (!is_dir($this->directorioFacturas)) {
                if (!@mkdir($this->directorioFacturas, 0775, true) && !is_dir($this->directorioFacturas)) {
                    throw new \DomainException('la ruta no se encontró'); // EXC01 CU:06
                }
            }

            $nombreArchivo = uniqid('factura_', true) . '.' . ($archivo->guessExtension() ?? 'jpg');
            $archivo->move($this->directorioFacturas, $nombreArchivo);

            return '/uploads/facturas/' . $nombreArchivo;
        } catch (FileException) {
            throw new \DomainException('la ruta no se encontró'); // EXC01 CU:06
        }
    }

    public function eliminarEgreso(EgresoCaja $egreso, Turno $turno): void
    {
        if ($egreso->getTurno()?->getId() !== $turno->getId()) {
            throw new \DomainException('El egreso no pertenece al turno actual.');
        }

        // Si tenía archivo de factura adjunto, lo borramos del servidor antes de eliminar el egreso
        $url = $egreso->getUrlFacturaFoto();
        if ($url !== null) {
            $rutaFisica = $this->directorioFacturas . '/' . basename($url);
            if (is_file($rutaFisica)) {
                @unlink($rutaFisica);
            }
        }

        $this->egresoRepository->eliminar($egreso);
    }
}
