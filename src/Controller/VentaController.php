<?php

namespace App\Controller;

use App\Entity\Venta;
use App\Servicio\Interfaz\TurnoServicioInterfaz;
use App\Servicio\Interfaz\VentaServicioInterfaz;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/venta')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class VentaController extends AbstractController
{
    private const SESSION_CARRITO_KEY = 'dventas_carrito_actual';

    public function __construct(
        private readonly TurnoServicioInterfaz $turnoServicio,
        private readonly VentaServicioInterfaz $ventaServicio
    ) {
    }

    #[Route('/agregar-item', name: 'app_venta_agregar_item', methods: ['POST'])]
    public function agregarItem(Request $request): Response
    {
        if ($this->turnoServicio->obtenerTurnoEnCurso() === null) {
            $this->addFlash('error', 'Debe completar la apertura de turno (CU04) primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        $codigo = $request->request->getString('codigo', '');
        $cantidadOImporte = (float) str_replace(',', '.', $request->request->getString('cantidad_importe', '0'));

        $session = $request->getSession();
        $carrito = $session->get(self::SESSION_CARRITO_KEY, []);

        try {
            $nuevoItem = $this->ventaServicio->prepararItemCarrito($codigo, $cantidadOImporte, $carrito);

            // Si ya existe el mismo PRODUCTO en el carrito, acumulamos cantidad y subtotal
            $fusionado = false;
            if ($nuevoItem['tipo'] === 'PRODUCTO') {
                foreach ($carrito as $idx => $itemExistente) {
                    if ($itemExistente['tipo'] === 'PRODUCTO' && $itemExistente['productoId'] === $nuevoItem['productoId']) {
                        $carrito[$idx]['cantidad'] += $nuevoItem['cantidad'];
                        $carrito[$idx]['subTotal'] = round($carrito[$idx]['precioUnitario'] * $carrito[$idx]['cantidad'], 2);
                        $fusionado = true;
                        break;
                    }
                }
            }

            if (!$fusionado) {
                $carrito[] = $nuevoItem;
            }

            $session->set(self::SESSION_CARRITO_KEY, array_values($carrito));
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_turno_index', ['modal' => 'venta']);
    }

    #[Route('/quitar-item/{indice}', name: 'app_venta_quitar_item', methods: ['POST'])]
    public function quitarItem(int $indice, Request $request): Response
    {
        $session = $request->getSession();
        $carrito = $session->get(self::SESSION_CARRITO_KEY, []);

        if (isset($carrito[$indice])) {
            unset($carrito[$indice]);
            $session->set(self::SESSION_CARRITO_KEY, array_values($carrito));
        }

        return $this->redirectToRoute('app_turno_index', ['modal' => 'venta']);
    }

    #[Route('/confirmar', name: 'app_venta_confirmar', methods: ['POST'])]
    public function confirmar(Request $request): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno === null) {
            $this->addFlash('error', 'Debe completar la apertura de turno (CU04) primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        $session = $request->getSession();
        $carrito = $session->get(self::SESSION_CARRITO_KEY, []);
        $metodoPago = $request->request->getString('metodo_pago', '');

        try {
            $this->ventaServicio->confirmarVenta($turno, $carrito, $metodoPago);
            $session->remove(self::SESSION_CARRITO_KEY);
            $this->addFlash('success', 'Venta registrada correctamente (' . $metodoPago . ').');
            return $this->redirectToRoute('app_turno_index');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
            return $this->redirectToRoute('app_turno_index', ['modal' => 'venta']);
        }
    }

    #[Route('/cancelar', name: 'app_venta_cancelar', methods: ['GET'])]
    public function cancelar(Request $request): Response
    {
        $request->getSession()->remove(self::SESSION_CARRITO_KEY);
        return $this->redirectToRoute('app_turno_index');
    }

    #[Route('/{id}/anular', name: 'app_venta_anular', methods: ['POST'])]
    public function anular(Venta $venta, Request $request): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno !== null && $this->isCsrfTokenValid('anular_venta_' . $venta->getId(), $request->request->getString('_token'))) {
            try {
                $this->ventaServicio->anularVenta($venta, $turno);
                $this->addFlash('success', 'Venta anulada y stock restaurado correctamente.');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->redirectToRoute('app_turno_index');
    }
}