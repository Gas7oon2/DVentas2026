<?php

namespace App\Controller;

use App\Entity\EgresoCaja;
use App\Entity\IngresoExterno;
use App\Form\EgresoCajaType;
use App\Form\IngresoExternoType;
use App\Servicio\Interfaz\MovimientoCajaServicioInterfaz;
use App\Servicio\Interfaz\TurnoServicioInterfaz;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/caja')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class MovimientoCajaController extends AbstractController
{
    public function __construct(
        private readonly TurnoServicioInterfaz $turnoServicio,
        private readonly MovimientoCajaServicioInterfaz $movimientoCajaServicio
    ) {
    }

    #[Route('/egreso/nuevo', name: 'app_caja_nuevo_egreso', methods: ['POST'])]
    public function nuevoEgreso(Request $request): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno === null) {
            $this->addFlash('error', 'Debe abrir un turno primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        $egreso = new EgresoCaja();
        $form = $this->createForm(EgresoCajaType::class, $egreso);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $archivoFactura = $form->get('facturaArchivo')->getData();
                $this->movimientoCajaServicio->registrarEgreso($egreso, $turno, $archivoFactura);
                $this->addFlash('success', 'Egreso registrado correctamente.');
                return $this->redirectToRoute('app_turno_index');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        } else {
            foreach ($form->getErrors(true) as $error) {
                $this->addFlash('error', $error->getMessage());
            }
        }

        return $this->redirectToRoute('app_turno_index', ['modal' => 'egreso']);
    }

    #[Route('/egreso/{id}/eliminar-factura', name: 'app_caja_eliminar_factura', methods: ['POST'])]
    public function eliminarFactura(EgresoCaja $egreso, Request $request): Response
    {
        if ($this->isCsrfTokenValid('eliminar_factura_' . $egreso->getId(), $request->request->getString('_token'))) {
            $this->movimientoCajaServicio->eliminarFacturaDeEgreso($egreso);
            $this->addFlash('success', 'Factura eliminada.');
        }

        return $this->redirectToRoute('app_turno_index');
    }

    #[Route('/ingreso/nuevo', name: 'app_caja_nuevo_ingreso', methods: ['POST'])]
    public function nuevoIngreso(Request $request): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno === null) {
            $this->addFlash('error', 'Debe abrir un turno primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        $ingreso = new IngresoExterno();
        $form = $this->createForm(IngresoExternoType::class, $ingreso);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->movimientoCajaServicio->registrarIngresoExterno($ingreso, $turno);
                $this->addFlash('success', 'Ingreso externo registrado correctamente.');
                return $this->redirectToRoute('app_turno_index');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        } else {
            foreach ($form->getErrors(true) as $error) {
                $this->addFlash('error', $error->getMessage());
            }
        }

        return $this->redirectToRoute('app_turno_index', ['modal' => 'ingreso']);
    }

    #[Route('/ingreso/{id}/eliminar', name: 'app_caja_eliminar_ingreso', methods: ['POST'])]
    public function eliminarIngreso(IngresoExterno $ingreso, Request $request): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno !== null && $this->isCsrfTokenValid('eliminar_ingreso_' . $ingreso->getId(), $request->request->getString('_token'))) {
            try {
                $this->movimientoCajaServicio->eliminarIngresoExterno($ingreso, $turno);
                $this->addFlash('success', 'Ingreso externo eliminado.');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->redirectToRoute('app_turno_index');
    }

    #[Route('/egreso/{id}/eliminar', name: 'app_caja_eliminar_egreso', methods: ['POST'])]
    public function eliminarEgreso(EgresoCaja $egreso, Request $request): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno !== null && $this->isCsrfTokenValid('eliminar_egreso_' . $egreso->getId(), $request->request->getString('_token'))) {
            try {
                $this->movimientoCajaServicio->eliminarEgreso($egreso, $turno);
                $this->addFlash('success', 'Egreso eliminado correctamente.');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->redirectToRoute('app_turno_index');
    }
}
