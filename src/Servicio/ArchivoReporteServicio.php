<?php

namespace App\Servicio;

use App\Entity\ArchivoReporteGenerado;
use App\Entity\Turno;
use App\Repository\TurnoRepository;
use App\Repository\VentaRepository;
use App\Servicio\Interfaz\ArchivoReporteServicioInterfaz;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Twig\Environment;

class ArchivoReporteServicio implements ArchivoReporteServicioInterfaz
{
    public const HORARIOS_TURNOS = [
        1 => '06:00 a 13:00',
        2 => '13:00 a 19:00',
        3 => '19:00 a 00:00',
        4 => '00:00 a 06:00',
    ];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly TurnoRepository $turnoRepository,
        private readonly VentaRepository $ventaRepository,
        private readonly Environment $twig,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir
    ) {
    }

    public function obtenerTurnosDelDia(\DateTimeInterface $fecha): array
    {
        $turnosCerrados = $this->turnoRepository->listarCerradosPorFecha($fecha);
        $resultado = [];

        foreach (self::HORARIOS_TURNOS as $numero => $franja) {
            $turno = $turnosCerrados[$numero] ?? null;

            if ($turno === null) {
                $resultado[$numero] = [
                    'existe' => false,
                    'numeroTurno' => $numero,
                    'franja' => $franja,
                    'turno' => null,
                    'totales' => [
                        'total' => 0.0,
                        'sube' => 0.0,
                        'cargaVirtual' => 0.0,
                        'tarjetas' => 0.0,
                        'varios' => 0.0,
                    ],
                ];
            } else {
                $desglose = $this->calcularDesgloseTurno($turno);
                $resultado[$numero] = [
                    'existe' => true,
                    'numeroTurno' => $numero,
                    'franja' => $franja,
                    'turno' => $turno,
                    'totales' => $desglose['totales'],
                ];
            }
        }

        return $resultado;
    }

    public function obtenerDetalleTurno(int $turnoId): array
    {
        $turno = $this->turnoRepository->find($turnoId);

        // EXC01 CU:14
        if ($turno === null || $turno->getEstado() !== 'CERRADO') {
            throw new \DomainException('Algo salió mal');
        }

        $desglose = $this->calcularDesgloseTurno($turno);
        $facturas = $this->extraerFacturasTurno($turno);

        return [
            'turno' => $turno,
            'franja' => self::HORARIOS_TURNOS[(int) $turno->getNumeroTurno()] ?? '',
            'totales' => $desglose['totales'],
            'detalleTarjetas' => $desglose['detalleTarjetas'],
            'facturas' => $facturas,
        ];
    }

    public function generarPdfReporte(array $turnoIds): array
    {
        $idsLimpios = array_values(array_unique(array_filter(array_map('intval', $turnoIds), fn (int $id) => $id > 0)));
        $turnos = $this->turnoRepository->buscarCerradosPorIds($idsLimpios);

        // EXC02 CU:14
        if (empty($turnos)) {
            throw new \DomainException('Los datos están incompletos, no se puede generar este archivo');
        }

        try {
            $resumenGeneral = [
                'total' => 0.0,
                'sube' => 0.0,
                'cargaVirtual' => 0.0,
                'tarjetas' => 0.0,
                'varios' => 0.0,
            ];

            $turnosProcesados = [];
            $periodoDesde = $turnos[0]->getFecha();
            $periodoHasta = $turnos[count($turnos) - 1]->getFecha();

            foreach ($turnos as $turno) {
                $desglose = $this->calcularDesgloseTurno($turno);
                $facturas = $this->extraerFacturasTurno($turno, true);

                $resumenGeneral['total'] += $desglose['totales']['total'];
                $resumenGeneral['sube'] += $desglose['totales']['sube'];
                $resumenGeneral['cargaVirtual'] += $desglose['totales']['cargaVirtual'];
                $resumenGeneral['tarjetas'] += $desglose['totales']['tarjetas'];
                $resumenGeneral['varios'] += $desglose['totales']['varios'];

                $turnosProcesados[] = [
                    'turno' => $turno,
                    'franja' => self::HORARIOS_TURNOS[(int) $turno->getNumeroTurno()] ?? '',
                    'totales' => $desglose['totales'],
                    'detalleTarjetas' => $desglose['detalleTarjetas'],
                    'facturas' => $facturas,
                ];
            }

            $ahora = new \DateTime();

            $html = $this->twig->render('archivo_reporte/pdf.html.twig', [
                'fechaGeneracion' => $ahora,
                'periodoDesde' => $periodoDesde,
                'periodoHasta' => $periodoHasta,
                'resumenGeneral' => $resumenGeneral,
                'turnosProcesados' => $turnosProcesados,
            ]);

            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $options->set('defaultFont', 'DejaVu Sans');

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $directorio = $this->projectDir . '/public/uploads/reportes';
            if (!is_dir($directorio)) {
                mkdir($directorio, 0775, true);
            }

            $nombreArchivo = sprintf('Reporte_Ventas_%s.pdf', $ahora->format('Ymd_His'));
            $rutaAbsoluta = $directorio . '/' . $nombreArchivo;
            $rutaRelativa = 'uploads/reportes/' . $nombreArchivo;

            if (file_put_contents($rutaAbsoluta, $dompdf->output()) === false) {
                throw new \RuntimeException('No se pudo escribir el archivo PDF.');
            }

            // Guarda el historial en ArchivoReporteGenerado + tabla intermedia (N:M)
            $archivoEntidad = new ArchivoReporteGenerado();
            $archivoEntidad->setFechaGeneracion($ahora);
            $archivoEntidad->setRutaArchivo($rutaRelativa);
            $archivoEntidad->setPeriodoDesde($periodoDesde);
            $archivoEntidad->setPeriodoHasta($periodoHasta);

            foreach ($turnos as $turno) {
                $archivoEntidad->addTurno($turno);
            }

            $this->em->persist($archivoEntidad);
            $this->em->flush();

            return [
                'rutaAbsoluta' => $rutaAbsoluta,
                'nombreArchivo' => $nombreArchivo,
            ];
        } catch (\DomainException $e) {
            throw $e;
        } catch (\Throwable) {
            // EXC02 CU:14
            throw new \DomainException('Los datos están incompletos, no se puede generar este archivo');
        }
    }

    private function calcularDesgloseTurno(Turno $turno): array
    {
        $ventasActivas = $this->ventaRepository->listarActivasPorTurno($turno);

        $sube = 0.0;
        $cargaVirtual = 0.0;
        $tarjetas = 0.0;
        $varios = 0.0;
        $detalleTarjetas = [];

        foreach ($ventasActivas as $venta) {
            foreach ($venta->getDetalleVentas() as $detalle) {
                $subtotal = (float) $detalle->getSubTotal();
                $clasificacion = $detalle->getClasificacionReporte();

                if ($clasificacion === 'CARGA_SUBE') {
                    $sube += $subtotal;
                } elseif ($clasificacion === 'CARGA_VIRTUAL') {
                    $cargaVirtual += $subtotal;
                } elseif ($clasificacion === 'TARJETA') {
                    $tarjetas += $subtotal;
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
                    $varios += $subtotal;
                }
            }
        }

        return [
            'totales' => [
                'total' => $sube + $cargaVirtual + $tarjetas + $varios,
                'sube' => $sube,
                'cargaVirtual' => $cargaVirtual,
                'tarjetas' => $tarjetas,
                'varios' => $varios,
            ],
            'detalleTarjetas' => array_values($detalleTarjetas),
        ];
    }

    private function extraerFacturasTurno(Turno $turno, bool $incluirBase64 = false): array
    {
        $facturas = [];

        foreach ($turno->getEgresoCajas() as $egreso) {
            $url = $egreso->getUrlFacturaFoto();
            if ($url === null || trim($url) === '') {
                continue;
            }

            $rutaLimpia = ltrim($url, '/');
            $rutaFisica = $this->projectDir . '/public/' . $rutaLimpia;
            $extension = strtolower(pathinfo($rutaFisica, PATHINFO_EXTENSION));
            $esImagen = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);

            $dataUri = null;
            if ($incluirBase64 && $esImagen && is_file($rutaFisica)) {
                $mime = match ($extension) {
                    'png' => 'image/png',
                    'gif' => 'image/gif',
                    'webp' => 'image/webp',
                    default => 'image/jpeg',
                };
                $contenido = file_get_contents($rutaFisica);
                if ($contenido !== false) {
                    $dataUri = 'data:' . $mime . ';base64,' . base64_encode($contenido);
                }
            }

            $facturas[] = [
                'proveedor' => $egreso->getNombreDestinatario(),
                'importe' => (float) $egreso->getImporte(),
                'fechaHora' => $egreso->getFechaHora(),
                'urlPublica' => '/' . $rutaLimpia,
                'nombreArchivo' => basename($rutaLimpia),
                'esImagen' => $esImagen,
                'dataUri' => $dataUri,
            ];
        }

        return $facturas;
    }
}
