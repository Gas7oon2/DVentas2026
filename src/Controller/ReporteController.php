<?php

namespace App\Controller;

use App\Repository\CategoriaRepository;
use App\Servicio\Interfaz\ReporteServicioInterfaz;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/reportes')]
#[IsGranted('ROLE_DUEÑO')]
class ReporteController extends AbstractController
{
    public function __construct(
        private readonly ReporteServicioInterfaz $reporteServicio,
        private readonly CategoriaRepository $categoriaRepository
    ) {
    }

    #[Route('', name: 'app_reporte_index', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $hoy = (new \DateTime('today'))->format('Y-m-d');

        $desde = $request->query->getString('desde', $hoy);
        $hasta = $request->query->getString('hasta', $hoy);
        $tipoReporte = $request->query->getString('tipo_reporte', '');
        $nombreProducto = $request->query->getString('producto', '');
        $categoriaId = $request->query->getInt('categoria_id', 0);
        $tipoMovimiento = $request->query->getString('tipo_movimiento', 'VENTA_PESOS');

        $resultado = null;
        $error = null;

        if ($request->query->has('buscar') && $tipoReporte !== '') {
            try {
                $resultado = $this->reporteServicio->generarReporte(
                    $desde,
                    $hasta,
                    $tipoReporte,
                    $nombreProducto,
                    $categoriaId > 0 ? $categoriaId : null,
                    $tipoMovimiento
                );
            } catch (\DomainException $e) {
                $error = $e->getMessage();
            }
        }

        return $this->render('reporte/index.html.twig', [
            'categorias' => $this->categoriaRepository->listarActivas(),
            'desde' => $desde,
            'hasta' => $hasta,
            'tipoReporte' => $tipoReporte,
            'nombreProducto' => $nombreProducto,
            'categoriaId' => $categoriaId,
            'tipoMovimiento' => $tipoMovimiento,
            'resultado' => $resultado,
            'error' => $error,
        ]);
    }
}