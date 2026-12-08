<?php

namespace App\Servicio\Interfaz;

use App\Entity\Turno;
use App\Entity\Venta;

interface VentaServicioInterfaz
{
    /**
     * Valida el código y la cantidad/importe y devuelve el ítem armado para agregar al carrito.
     *
     * @return array{
     *     productoId: int,
     *     codigo: string,
     *     nombre: string,
     *     tipo: string,
     *     cantidad: int|null,
     *     precioUnitario: float|null,
     *     subTotal: float
     * }
     */
    public function prepararItemCarrito(string $codigo, float $valorCantidadOImporte, array $carritoActual): array;

    /**
     * Persiste la venta, sus detalles, descuenta stock y registra MovimientoStock ('Salida por venta').
     *
     * @param array<int, array<string, mixed>> $itemsCarrito
     */
    public function confirmarVenta(Turno $turno, array $itemsCarrito, string $metodoPago): Venta;

    /**
     * FA01 CU:08: Anula una venta activa del turno y revierte el stock de los productos.
     */
    public function anularVenta(Venta $venta, Turno $turno): void;

    /**
     * @return Venta[]
     */
    public function listarVentasActivasDelTurno(Turno $turno): array;
}