<?php

namespace App\Controller;

use App\Servicio\Interfaz\ArchivoReporteServicioInterfaz;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/archivo-reportes')]
class ArchivoReporteController extends AbstractController
{
    public function __construct(
        private readonly ArchivoReporteServicioInterfaz $archivoReporteServicio
    ) {
    }

    #[Route('', name: 'app_archivo_reporte_index', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $hoy = new \DateTime('today');
        $minFecha = (clone $hoy)->modify('-30 days');

        $fechaStr = $request->query->getString('fecha', $hoy->format('Y-m-d'));
        try {
            $fechaActual = new \DateTime($fechaStr);
        } catch (\Throwable) {
            $fechaActual = clone $hoy;
        }

        if ($fechaActual > $hoy) {
            $fechaActual = clone $hoy;
        }
        if ($fechaActual < $minFecha) {
            $fechaActual = clone $minFecha;
        }

        $fechaAnterior = $fechaActual > $minFecha ? (clone $fechaActual)->modify('-1 day')->format('Y-m-d') : null;
        $fechaSiguiente = $fechaActual < $hoy ? (clone $fechaActual)->modify('+1 day')->format('Y-m-d') : null;

        $detalleVista = null;
        $vistaTurnoId = $request->query->getInt('vista_turno', 0);
        if ($vistaTurnoId > 0) {
            try {
                $detalleVista = $this->archivoReporteServicio->obtenerDetalleTurno($vistaTurnoId);
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('archivo_reporte/index.html.twig', [
            'fechaActual' => $fechaActual,
            'minFecha' => $minFecha->format('Y-m-d'),
            'maxFecha' => $hoy->format('Y-m-d'),
            'fechaAnterior' => $fechaAnterior,
            'fechaSiguiente' => $fechaSiguiente,
            'turnosDia' => $this->archivoReporteServicio->obtenerTurnosDelDia($fechaActual),
            'detalleVista' => $detalleVista,
        ]);
    }

    #[Route('/generar', name: 'app_archivo_reporte_generar', methods: ['POST'])]
    public function generar(Request $request): Response
    {
        $token = $request->request->getString('_token');
        if (!$this->isCsrfTokenValid('generar_archivo_reporte', $token)) {
            $this->addFlash('error', 'Token de seguridad inválido. Intente nuevamente.');
            return $this->redirectToRoute('app_archivo_reporte_index');
        }

        $ids = $request->request->all('turnos_seleccionados');

        try {
            $resultado = $this->archivoReporteServicio->generarPdfReporte($ids);

            $response = new BinaryFileResponse($resultado['rutaAbsoluta']);
            $response->setContentDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT,
                $resultado['nombreArchivo']
            );
            $response->headers->set('Content-Type', 'application/pdf');

            return $response;
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
            return $this->redirectToRoute('app_archivo_reporte_index');
        }
    }
}