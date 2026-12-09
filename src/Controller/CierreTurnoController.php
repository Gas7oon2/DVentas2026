<?php

namespace App\Controller;

use App\Servicio\Interfaz\CierreTurnoServicioInterfaz;
use App\Servicio\Interfaz\TurnoServicioInterfaz;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/turno/cierre')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class CierreTurnoController extends AbstractController
{
    public function __construct(
        private readonly TurnoServicioInterfaz $turnoServicio,
        private readonly CierreTurnoServicioInterfaz $cierreTurnoServicio,
        private readonly TokenStorageInterface $tokenStorage
    ) {
    }

    #[Route('/confirmar', name: 'app_turno_cerrar_confirmar', methods: ['POST'])]
    public function confirmar(Request $request): Response
    {
        $turno = $this->turnoServicio->obtenerTurnoEnCurso();
        if ($turno === null) {
            $this->addFlash('error', 'No hay un turno abierto para cerrar.');
            return $this->redirectToRoute('app_turno_index');
        }

        if (!$this->isCsrfTokenValid('cerrar_turno_' . $turno->getId(), $request->request->getString('_token'))) {
            $this->addFlash('error', 'Token de seguridad inválido.');
            return $this->redirectToRoute('app_turno_index', ['modal' => 'cierre']);
        }

        try {
            $this->cierreTurnoServicio->cerrarTurnoDefinitivamente($turno);

            // Cierra la sesión activa y redirige al Login (CU:02)
            $this->tokenStorage->setToken(null);
            $request->getSession()->invalidate();

            return $this->redirectToRoute('app_login');
        } catch (\DomainException | \RuntimeException $e) {
            $this->addFlash('error', $e->getMessage());
            return $this->redirectToRoute('app_turno_index', ['modal' => 'cierre']);
        }
    }
}