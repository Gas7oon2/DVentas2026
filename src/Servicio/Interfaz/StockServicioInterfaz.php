<?php

namespace App\Servicio\Interfaz;

use App\Entity\Categoria;
use App\Entity\MovimientoStock;
use App\Entity\ProductoServicio;
use App\Entity\Turno;

interface StockServicioInterfaz
{
    /**
     * @return Categoria[]
     */
    public function obtenerCategoriasConProductos(): array;

    /**
     * @return MovimientoStock[]
     */
    public function listarMovimientosDelTurno(Turno $turno): array;

    public function agregarStock(ProductoServicio $producto, int $cantidad, Turno $turno, ?string $observacion = null): void;

    public function quitarStock(ProductoServicio $producto, int $cantidad, string $motivo, Turno $turno, ?string $observacion = null): void;

    public function actualizarPrecios(ProductoServicio $producto, float $precioCompra, float $precioVenta): void;

    public function eliminarProducto(ProductoServicio $producto): void;

    public function eliminarCategoria(Categoria $categoria): void;
}