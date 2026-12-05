<?php

namespace App\Entity;

use App\Repository\ProductoServicioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductoServicioRepository::class)]
class ProductoServicio
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'productoServicios')]
    private ?Categoria $categoria = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $codigo = null;

    #[ORM\Column(length: 150)]
    private ?string $nombre = null;

    #[ORM\Column(length: 20)]
    private ?string $tipo = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $precioCompra = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $precioVenta = null;

    #[ORM\Column(nullable: true)]
    private ?int $cantidadActual = null;

    #[ORM\Column]
    private ?bool $activo = true;

    /**
     * @var Collection<int, MovimientoStock>
     */
    #[ORM\OneToMany(targetEntity: MovimientoStock::class, mappedBy: 'productoServicio')]
    private Collection $movimientoStocks;

    public function __construct()
    {
        $this->movimientoStocks = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategoria(): ?Categoria
    {
        return $this->categoria;
    }

    public function setCategoria(?Categoria $categoria): static
    {
        $this->categoria = $categoria;

        return $this;
    }

    public function getCodigo(): ?string
    {
        return $this->codigo;
    }

    public function setCodigo(string $codigo): static
    {
        $this->codigo = $codigo;

        return $this;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getPrecioCompra(): ?string
    {
        return $this->precioCompra;
    }

    public function setPrecioCompra(?string $precioCompra): static
    {
        $this->precioCompra = $precioCompra;

        return $this;
    }

    public function getPrecioVenta(): ?string
    {
        return $this->precioVenta;
    }

    public function setPrecioVenta(?string $precioVenta): static
    {
        $this->precioVenta = $precioVenta;

        return $this;
    }

    public function getCantidadActual(): ?int
    {
        return $this->cantidadActual;
    }

    public function setCantidadActual(?int $cantidadActual): static
    {
        $this->cantidadActual = $cantidadActual;

        return $this;
    }

    public function isActivo(): ?bool
    {
        return $this->activo;
    }

    public function setActivo(bool $activo): static
    {
        $this->activo = $activo;

        return $this;
    }

    /**
     * @return Collection<int, MovimientoStock>
     */
    public function getMovimientoStocks(): Collection
    {
        return $this->movimientoStocks;
    }

    public function addMovimientoStock(MovimientoStock $movimientoStock): static
    {
        if (!$this->movimientoStocks->contains($movimientoStock)) {
            $this->movimientoStocks->add($movimientoStock);
            $movimientoStock->setProductoServicio($this);
        }

        return $this;
    }

    public function removeMovimientoStock(MovimientoStock $movimientoStock): static
    {
        if ($this->movimientoStocks->removeElement($movimientoStock)) {
            // set the owning side to null (unless already changed)
            if ($movimientoStock->getProductoServicio() === $this) {
                $movimientoStock->setProductoServicio(null);
            }
        }

        return $this;
    }

    public function getGanancia(): ?string
  {
    if ($this->tipo !== 'PRODUCTO' || $this->precioVenta === null || $this->precioCompra === null) {
        return null;
    }

    return bcsub($this->precioVenta, $this->precioCompra, 2);
  }
}
