<?php

namespace App\Entity;

use App\Repository\TipoEgresoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TipoEgresoRepository::class)]
class TipoEgreso
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $nombre = null;

    #[ORM\Column]
    private ?bool $requiereFactura = null;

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

    public function isRequiereFactura(): ?bool
    {
        return $this->requiereFactura;
    }

    public function setRequiereFactura(bool $requiereFactura): static
    {
        $this->requiereFactura = $requiereFactura;

        return $this;
    }
}
