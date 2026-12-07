<?php

namespace App\Servicio\Interfaz;

use App\Entity\Categoria;
use App\Entity\ProductoServicio;

interface CatalogoServicioInterfaz
{
    public function crearCategoria(Categoria $categoria): Categoria;

    public function crearProducto(ProductoServicio $producto): ProductoServicio;

    public function existenCategoriasActivas(): bool;
}
