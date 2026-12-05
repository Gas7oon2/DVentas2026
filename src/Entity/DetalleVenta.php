<?php

namespace App\Entity;

use App\Repository\DetalleVentaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DetalleVentaRepository::class)]
class DetalleVenta
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'detalleVentas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Venta $venta = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?ProductoServicio $productoServicio = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $subTotal = null;

    #[ORM\Column(nullable: true)]
    private ?int $cantidad = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $importe = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $precioCompraHistorico = null;

    #[ORM\Column(length: 30)]
    private ?string $clasificacionReporte = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVenta(): ?Venta
    {
        return $this->venta;
    }

    public function setVenta(?Venta $venta): static
    {
        $this->venta = $venta;

        return $this;
    }

    public function getProductoServicio(): ?ProductoServicio
    {
        return $this->productoServicio;
    }

    public function setProductoServicio(?ProductoServicio $productoServicio): static
    {
        $this->productoServicio = $productoServicio;

        return $this;
    }

    public function getSubTotal(): ?string
    {
        return $this->subTotal;
    }

    public function setSubTotal(string $subTotal): static
    {
        $this->subTotal = $subTotal;

        return $this;
    }

    public function getCantidad(): ?int
    {
        return $this->cantidad;
    }

    public function setCantidad(?int $cantidad): static
    {
        $this->cantidad = $cantidad;

        return $this;
    }

    public function getImporte(): ?string
    {
        return $this->importe;
    }

    public function setImporte(string $importe): static
    {
        $this->importe = $importe;

        return $this;
    }

    public function getPrecioCompraHistorico(): ?string
    {
        return $this->precioCompraHistorico;
    }

    public function setPrecioCompraHistorico(?string $precioCompraHistorico): static
    {
        $this->precioCompraHistorico = $precioCompraHistorico;

        return $this;
    }

    public function getClasificacionReporte(): ?string
    {
        return $this->clasificacionReporte;
    }

    public function setClasificacionReporte(string $clasificacionReporte): static
    {
        $this->clasificacionReporte = $clasificacionReporte;

        return $this;
    }
}
