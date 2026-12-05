<?php

namespace App\Entity;

use App\Repository\MovimientoStockRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MovimientoStockRepository::class)]
class MovimientoStock
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'movimientoStocks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ProductoServicio $productoServicio = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Turno $turno = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?DetalleVenta $detalleVenta = null;

    #[ORM\Column(length: 30)]
    private ?string $tipoMovimiento = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $observacion = null;

    #[ORM\Column]
    private ?\DateTime $fechaHora = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getTurno(): ?Turno
    {
        return $this->turno;
    }

    public function setTurno(?Turno $turno): static
    {
        $this->turno = $turno;

        return $this;
    }

    public function getDetalleVenta(): ?DetalleVenta
    {
        return $this->detalleVenta;
    }

    public function setDetalleVenta(?DetalleVenta $detalleVenta): static
    {
        $this->detalleVenta = $detalleVenta;

        return $this;
    }

    public function getTipoMovimiento(): ?string
    {
        return $this->tipoMovimiento;
    }

    public function setTipoMovimiento(string $tipoMovimiento): static
    {
        $this->tipoMovimiento = $tipoMovimiento;

        return $this;
    }

    public function getObservacion(): ?string
    {
        return $this->observacion;
    }

    public function setObservacion(?string $observacion): static
    {
        $this->observacion = $observacion;

        return $this;
    }

    public function getFechaHora(): ?\DateTime
    {
        return $this->fechaHora;
    }

    public function setFechaHora(\DateTime $fechaHora): static
    {
        $this->fechaHora = $fechaHora;

        return $this;
    }
}
