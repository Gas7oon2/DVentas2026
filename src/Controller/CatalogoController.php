<?php

namespace App\Controller;

use App\Entity\Categoria;
use App\Entity\ProductoServicio;
use App\Form\CategoriaType;
use App\Form\ProductoType;
use App\Servicio\Interfaz\CatalogoServicioInterfaz;
use App\Servicio\Interfaz\TurnoServicioInterfaz;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/catalogo')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class CatalogoController extends AbstractController
{
    public function __construct(
        private readonly TurnoServicioInterfaz $turnoServicio,
        private readonly CatalogoServicioInterfaz $catalogoServicio
    ) {
    }

    #[Route('/categoria/nueva', name: 'app_catalogo_nueva_categoria', methods: ['POST'])]
    public function nuevaCategoria(Request $request): Response
    {
        if ($this->turnoServicio->obtenerTurnoEnCurso() === null) {
            $this->addFlash('error', 'Debe completar la apertura de turno (CU04) primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        $categoria = new Categoria();
        $form = $this->createForm(CategoriaType::class, $categoria);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->catalogoServicio->crearCategoria($categoria);
                $this->addFlash('success', 'La categoría ha sido creada con éxito'); // CU:11 paso 4
                return $this->redirectToRoute('app_turno_index');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        } else {
            foreach ($form->getErrors(true) as $error) {
                $this->addFlash('error', $error->getMessage());
            }
        }

        return $this->redirectToRoute('app_turno_index', ['modal' => 'categoria']);
    }

    #[Route('/producto/nuevo', name: 'app_catalogo_nuevo_producto', methods: ['POST'])]
    public function nuevoProducto(Request $request): Response
    {
        if ($this->turnoServicio->obtenerTurnoEnCurso() === null) {
            $this->addFlash('error', 'Debe completar la apertura de turno (CU04) primero.');
            return $this->redirectToRoute('app_turno_index');
        }

        $producto = new ProductoServicio();
        $form = $this->createForm(ProductoType::class, $producto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->catalogoServicio->crearProducto($producto);
                $this->addFlash('success', 'Nuevo producto agregado exitosamente'); // CU:10 paso 4
                return $this->redirectToRoute('app_turno_index');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        } else {
            foreach ($form->getErrors(true) as $error) {
                $this->addFlash('error', $error->getMessage());
            }
        }

        return $this->redirectToRoute('app_turno_index', ['modal' => 'producto']);
    }
}
