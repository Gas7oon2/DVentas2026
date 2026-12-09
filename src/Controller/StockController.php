<?php

namespace App\Controller;

use App\Entity\Categoria;
use App\Entity\ProductoServicio;
use App\Servicio\Interfaz\StockServicioInterfaz;
use App\Servicio\Interfaz\TurnoServicioInterfaz;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/stock')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class StockController extends AbstractController
{
    public function __construct(
        private readonly TurnoServicioInterfaz $turnoServicio,
        private readonly StockServicioInterfaz $stockServicio
    ) {
    }

    #[Route('', name: 'app_stock_index', methods: ['GET'])]
    public function index(): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno === null) {
            $this->addFlash('error', 'Debe completar la apertura de turno (CU04) primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        return $this->render('stock/index.html.twig', [
            'turno' => $turno,
            'fechaSistema' => $turno->getFecha(),
            'categoriasStock' => $this->stockServicio->obtenerCategoriasConProductos(),
            'movimientosStock' => $this->stockServicio->listarMovimientosDelTurno($turno),
        ]);
    }

    #[Route('/producto/{id}/agregar', name: 'app_stock_agregar', methods: ['POST'])]
    public function agregar(ProductoServicio $producto, Request $request): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno === null) {
            $this->addFlash('error', 'Debe completar la apertura de turno (CU04) primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        $cantidad = $request->request->getInt('cantidad', 0);
        $observacion = $request->request->getString('observacion', '');

        try {
            $this->stockServicio->agregarStock($producto, $cantidad, $turno, $observacion);
            $this->addFlash('success', 'se ha agregado la cantidad correctamente');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_stock_index');
    }

    #[Route('/producto/{id}/quitar', name: 'app_stock_quitar', methods: ['POST'])]
    public function quitar(ProductoServicio $producto, Request $request): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno === null) {
            $this->addFlash('error', 'Debe completar la apertura de turno (CU04) primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        $cantidad = $request->request->getInt('cantidad', 0);
        $motivo = $request->request->getString('motivo', '');
        $observacion = $request->request->getString('observacion', '');

        try {
            $this->stockServicio->quitarStock($producto, $cantidad, $motivo, $turno, $observacion);
            $this->addFlash('success', 'Se ha restado la cantidad correctamente');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_stock_index');
    }

    #[Route('/producto/{id}/precios', name: 'app_stock_actualizar_precios', methods: ['POST'])]
    public function actualizarPrecios(ProductoServicio $producto, Request $request): Response
    {
        if ($this->turnoServicio->obtenerTurnoEnCurso() === null) {
            $this->addFlash('error', 'Debe completar la apertura de turno (CU04) primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        $precioCompra = (float) str_replace(',', '.', $request->request->getString('precio_compra', '0'));
        $precioVenta = (float) str_replace(',', '.', $request->request->getString('precio_venta', '0'));

        try {
            $this->stockServicio->actualizarPrecios($producto, $precioCompra, $precioVenta);
            $this->addFlash('success', 'Se ha modificado el precio correctamente');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_stock_index');
    }

    #[Route('/producto/{id}/eliminar', name: 'app_stock_eliminar_producto', methods: ['POST'])]
    public function eliminarProducto(ProductoServicio $producto, Request $request): Response
    {
        if ($this->isCsrfTokenValid('eliminar_producto_' . $producto->getId(), $request->request->getString('_token'))) {
            try {
                $this->stockServicio->eliminarProducto($producto);
                $this->addFlash('success', 'Producto eliminado correctamente.');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->redirectToRoute('app_stock_index');
    }

    #[Route('/categoria/{id}/eliminar', name: 'app_stock_eliminar_categoria', methods: ['POST'])]
    public function eliminarCategoria(Categoria $categoria, Request $request): Response
    {
        if ($this->isCsrfTokenValid('eliminar_categoria_' . $categoria->getId(), $request->request->getString('_token'))) {
            try {
                $this->stockServicio->eliminarCategoria($categoria);
                $this->addFlash('success', 'Categoría y productos asociados eliminados correctamente.');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->redirectToRoute('app_stock_index');
    }
}