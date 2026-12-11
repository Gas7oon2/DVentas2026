<?php

namespace App\Controller;

use App\Entity\Categoria;
use App\Entity\EgresoCaja;
use App\Entity\IngresoExterno;
use App\Entity\ProductoServicio;
use App\Entity\Turno;
use App\Entity\Usuario;
use App\Form\AbrirTurnoType;
use App\Form\CategoriaType;
use App\Form\EgresoCajaType;
use App\Form\IngresoExternoType;
use App\Form\ProductoType;
use App\Servicio\Interfaz\VentaServicioInterfaz;
use App\Servicio\Interfaz\MovimientoCajaServicioInterfaz;
use App\Servicio\Interfaz\TurnoServicioInterfaz;
use App\Servicio\Interfaz\CierreTurnoServicioInterfaz;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/turno')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class TurnoController extends AbstractController
{
    public function __construct(
        private readonly TurnoServicioInterfaz $turnoServicio,
        private readonly MovimientoCajaServicioInterfaz $movimientoCajaServicio,
        private readonly VentaServicioInterfaz $ventaServicio,
        private readonly CierreTurnoServicioInterfaz $cierreTurnoServicio,

    ) {
    }

    #[Route('', name: 'app_turno_index', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        /** @var Usuario $usuario */
        $usuario = $this->getUser();
        $turnoEnCurso = $this->turnoServicio->obtenerTurnoEnCurso();

        $esDueno = $this->isGranted('ROLE_DUEÑO') || $this->isGranted('ROLE_DUENO');
        $bloqueadoPorOtroTurno = $turnoEnCurso !== null
            && !$esDueno
            && $usuario !== null
            && $turnoEnCurso->getUsuario()?->getId() !== $usuario->getId();

        if ($bloqueadoPorOtroTurno) {
            return $this->render('turno/bloqueado.html.twig', [
                'mensaje' => 'Hay un turno en curso',
            ]);
        }

        $mostrarFormularioSaldos = $request->query->getBoolean('abrir', false);
        $modoEdicion = $request->query->getBoolean('editar', false);
        $modalAbierto = $request->query->getString('modal', '');

        // RN01 / EXC01 (CU03): Si intenta abrir cuando ya hay un turno en curso
        if ($mostrarFormularioSaldos && $turnoEnCurso !== null) {
            $this->addFlash('error', 'Hay un turno en curso');
            return $this->redirectToRoute('app_turno_index');
        }

        // RN07 (CU04): Si intenta editar cabecera cuando ya hay ventas
        if ($modoEdicion && ($turnoEnCurso === null || !$this->turnoServicio->puedeEditarCabecera($turnoEnCurso))) {
            $this->addFlash('error', 'No se puede editar la cabecera porque ya se efectuaron ventas en este turno.');
            return $this->redirectToRoute('app_turno_index');
        }

        $turnoFormEntity = ($modoEdicion && $turnoEnCurso !== null) ? $turnoEnCurso : new Turno();
        $form = $this->createForm(AbrirTurnoType::class, $turnoFormEntity);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($modoEdicion) {
                $modoEdicion = true;
            } else {
                $mostrarFormularioSaldos = true;
            }

            if ($form->isValid()) {
                try {
                    if ($modoEdicion && $turnoEnCurso !== null) {
                        $this->turnoServicio->editarSaldosIniciales($turnoFormEntity);
                        $this->addFlash('success', 'Saldos iniciales actualizados correctamente.');
                    } else {
                        $this->turnoServicio->abrirTurnoConSaldosIniciales($turnoFormEntity, $usuario);
                        $this->addFlash('success', 'Turno abierto y saldos iniciales registrados correctamente.');
                    }

                    return $this->redirectToRoute('app_turno_index');
                } catch (\DomainException $e) {
                    $this->addFlash('error', $e->getMessage());
                }
            }
        }

        $formEgreso = $this->createForm(EgresoCajaType::class, new EgresoCaja(), [
            'action' => $this->generateUrl('app_caja_nuevo_egreso'),
        ]);

        $formIngreso = $this->createForm(IngresoExternoType::class, new IngresoExterno(), [
            'action' => $this->generateUrl('app_caja_nuevo_ingreso'),
        ]);

        $formCategoria = $this->createForm(CategoriaType::class, new Categoria(), [
            'action' => $this->generateUrl('app_catalogo_nueva_categoria'),
        ]);

        $formProducto = $this->createForm(ProductoType::class, new ProductoServicio(), [
            'action' => $this->generateUrl('app_catalogo_nuevo_producto'),
        ]);

        return $this->render('turno/index.html.twig', [
            'turno' => $turnoEnCurso,
            'fechaSistema' => $turnoEnCurso ? $turnoEnCurso->getFecha() : new \DateTime(),
            'mostrarFormularioSaldos' => $mostrarFormularioSaldos,
            'modoEdicion' => $modoEdicion,
            'modalAbierto' => $modalAbierto,
            'puedeEditarCabecera' => $turnoEnCurso !== null && $this->turnoServicio->puedeEditarCabecera($turnoEnCurso),
            'form' => $form->createView(),
            'formEgreso' => $formEgreso->createView(),
            'formIngreso' => $formIngreso->createView(),
            'formCategoria' => $formCategoria->createView(),
            'formProducto' => $formProducto->createView(),
            'egresos' => $turnoEnCurso ? $this->movimientoCajaServicio->listarEgresosDelTurno($turnoEnCurso) : [],
            'ingresos' => $turnoEnCurso ? $this->movimientoCajaServicio->listarIngresosDelTurno($turnoEnCurso) : [],
            'carritoVenta' => $request->getSession()->get('dventas_carrito_actual', []),
            'ventas' => $turnoEnCurso ? $this->ventaServicio->listarVentasActivasDelTurno($turnoEnCurso) : [],
            'resumenCierre' => ($modalAbierto === 'cierre' && $turnoEnCurso !== null) ? $this->cierreTurnoServicio->obtenerResumenCierre($turnoEnCurso) : null,
            
        ]);
    }
}

