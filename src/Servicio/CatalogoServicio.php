<?php

namespace App\Servicio;

use App\Entity\Categoria;
use App\Entity\ProductoServicio;
use App\Repository\CategoriaRepository;
use App\Repository\ProductoServicioRepository;
use App\Servicio\Interfaz\CatalogoServicioInterfaz;

class CatalogoServicio implements CatalogoServicioInterfaz
{
    public function __construct(
        private readonly CategoriaRepository $categoriaRepository,
        private readonly ProductoServicioRepository $productoRepository
    ) {
    }

    public function crearCategoria(Categoria $categoria): Categoria
    {
        $nombre = trim((string) $categoria->getNombre());

        // EXC01 CU:11
        if ($nombre === '') {
            throw new \DomainException('No se puede guardar la categoría sin nombre');
        }

        // RN01 CU:11
        if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/', $nombre)) {
            throw new \DomainException('El nombre de la categoría debe ser en letras.');
        }

        // EXC02 CU:11
        if ($this->categoriaRepository->existeNombre($nombre)) {
            throw new \DomainException('No puede haber dos categorías con el mismo nombre');
        }

        $categoria->setNombre($nombre);
        $categoria->setActivo(true);
        $this->categoriaRepository->guardar($categoria);

        return $categoria;
    }

    public function crearProducto(ProductoServicio $producto): ProductoServicio
    {
        // RN05 CU:10
        if (!$this->existenCategoriasActivas() || $producto->getCategoria() === null) {
            throw new \DomainException('Debe existir al menos una categoría para poder agregar un producto nuevo.');
        }

        // RN01 / EXC01 CU:10
        $nombre = trim((string) $producto->getNombre());
        if ($nombre === '' || !preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s]+$/', $nombre) || $this->productoRepository->existeNombre($nombre)) {
            throw new \DomainException('El nombre no corresponde, intente de nuevo');
        }

        // RN03 / EXC03 CU:10
        $codigo = trim((string) $producto->getCodigo());
        if (!preg_match('/^\d+$/', $codigo)) {
            throw new \DomainException('El código del producto debe ser numérico.');
        }
        if ($this->productoRepository->existeCodigo($codigo)) {
            throw new \DomainException('El código ya pertenece a un producto, por favor intente con otro');
        }

        // RN02 / EXC02 CU:10
        if ((float) $producto->getPrecioCompra() < 50) {
            throw new \DomainException('El precio debe ser mayor a 50 pesos');
        }

        // RN04 / EXC04 CU:10
        if ($producto->getCantidadActual() === null || $producto->getCantidadActual() < 0) {
            throw new \DomainException('La cantidad de inicialización debe ser mayor a 0');
        }

        $producto->setNombre($nombre);
        $producto->setCodigo($codigo);
        $producto->setTipo('PRODUCTO');
        $producto->setActivo(true);

        $this->productoRepository->guardar($producto);

        return $producto;
    }

    public function existenCategoriasActivas(): bool
    {
        return count($this->categoriaRepository->listarActivas()) > 0;
    }
}

