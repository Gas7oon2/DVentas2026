<?php

namespace App\Entity;

use App\Repository\VentaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VentaRepository::class)]
class Venta
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'ventas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Turno $turno = null;

    #[ORM\Column]
    private ?\DateTime $fechaHora = null;

    #[ORM\Column(length: 20)]
    private ?string $metodoPago = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $totalVenta = null;

    #[ORM\Column(length: 20)]
    private ?string $estado = 'ACTIVA';

    #[ORM\Column(nullable: true)]
    private ?\DateTime $fechaAnulacion = null;

    /**
     * @var Collection<int, DetalleVenta>
     */
    #[ORM\OneToMany(targetEntity: DetalleVenta::class, mappedBy: 'venta', orphanRemoval: true)]
    private Collection $detalleVentas;

    public function __construct()
    {
        $this->detalleVentas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getFechaHora(): ?\DateTime
    {
        return $this->fechaHora;
    }

    public function setFechaHora(\DateTime $fechaHora): static
    {
        $this->fechaHora = $fechaHora;

        return $this;
    }

    public function getMetodoPago(): ?string
    {
        return $this->metodoPago;
    }

    public function setMetodoPago(string $metodoPago): static
    {
        $this->metodoPago = $metodoPago;

        return $this;
    }

    public function getTotalVenta(): ?string
    {
        return $this->totalVenta;
    }

    public function setTotalVenta(string $totalVenta): static
    {
        $this->totalVenta = $totalVenta;

        return $this;
    }

    public function getEstado(): ?string
    {
        return $this->estado;
    }

    public function setEstado(string $estado): static
    {
        $this->estado = $estado;

        return $this;
    }

    public function getFechaAnulacion(): ?\DateTime
    {
        return $this->fechaAnulacion;
    }

    public function setFechaAnulacion(?\DateTime $fechaAnulacion): static
    {
        $this->fechaAnulacion = $fechaAnulacion;

        return $this;
    }

    /**
     * @return Collection<int, DetalleVenta>
     */
    public function getDetalleVentas(): Collection
    {
        return $this->detalleVentas;
    }

    public function addDetalleVenta(DetalleVenta $detalleVenta): static
    {
        if (!$this->detalleVentas->contains($detalleVenta)) {
            $this->detalleVentas->add($detalleVenta);
            $detalleVenta->setVenta($this);
        }

        return $this;
    }

    public function removeDetalleVenta(DetalleVenta $detalleVenta): static
    {
        if ($this->detalleVentas->removeElement($detalleVenta)) {
            // set the owning side to null (unless already changed)
            if ($detalleVenta->getVenta() === $this) {
                $detalleVenta->setVenta(null);
            }
        }

        return $this;
    }
}
