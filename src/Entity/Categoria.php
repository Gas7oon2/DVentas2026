<?php

namespace App\Entity;

use App\Repository\CategoriaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoriaRepository::class)]
class Categoria
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $nombre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descripcion = null;

    #[ORM\Column]
    private ?bool $activo = true;

    /**
     * @var Collection<int, ProductoServicio>
     */
    #[ORM\OneToMany(targetEntity: ProductoServicio::class, mappedBy: 'categoria')]
    private Collection $productoServicios;

    public function __construct()
    {
        $this->productoServicios = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(?string $descripcion): static
    {
        $this->descripcion = $descripcion;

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
     * @return Collection<int, ProductoServicio>
     */
    public function getProductoServicios(): Collection
    {
        return $this->productoServicios;
    }

    public function addProductoServicio(ProductoServicio $productoServicio): static
    {
        if (!$this->productoServicios->contains($productoServicio)) {
            $this->productoServicios->add($productoServicio);
            $productoServicio->setCategoria($this);
        }

        return $this;
    }

    public function removeProductoServicio(ProductoServicio $productoServicio): static
    {
        if ($this->productoServicios->removeElement($productoServicio)) {
            // set the owning side to null (unless already changed)
            if ($productoServicio->getCategoria() === $this) {
                $productoServicio->setCategoria(null);
            }
        }

        return $this;
    }
}
