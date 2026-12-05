<?php

namespace App\Controller;

use App\Entity\Usuario;
use App\Form\RegistroUsuarioType;
use App\Servicio\Interfaz\RegistroUsuarioServicioInterfaz;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RegistroController extends AbstractController
{
    public function __construct(
        private readonly RegistroUsuarioServicioInterfaz $registroUsuarioServicio,
    ) {}

    #[Route('/registro', name: 'app_registro', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        $usuario = new Usuario();
        $form = $this->createForm(RegistroUsuarioType::class, $usuario);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = (string) $form->get('plainPassword')->getData();

            try {
                $this->registroUsuarioServicio->registrarEmpleado($usuario, $plainPassword);

                return $this->redirectToRoute('app_login');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('registro/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
