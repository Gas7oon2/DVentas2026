<?php

namespace App\Entity;

use App\Repository\EgresoCajaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EgresoCajaRepository::class)]
class EgresoCaja
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'egresoCajas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Turno $turno = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TipoEgreso $tipoEgreso = null;

    #[ORM\Column(length: 150)]
    private ?string $nombreDestinatario = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $importe = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $urlFacturaFoto = null;

    #[ORM\Column]
    private ?\DateTime $fechaHora = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nota = null;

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

    public function getTipoEgreso(): ?TipoEgreso
    {
        return $this->tipoEgreso;
    }

    public function setTipoEgreso(?TipoEgreso $tipoEgreso): static
    {
        $this->tipoEgreso = $tipoEgreso;

        return $this;
    }

    public function getNombreDestinatario(): ?string
    {
        return $this->nombreDestinatario;
    }

    public function setNombreDestinatario(string $nombreDestinatario): static
    {
        $this->nombreDestinatario = $nombreDestinatario;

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

    public function getUrlFacturaFoto(): ?string
    {
        return $this->urlFacturaFoto;
    }

    public function setUrlFacturaFoto(?string $urlFacturaFoto): static
    {
        $this->urlFacturaFoto = $urlFacturaFoto;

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

    public function getNota(): ?string
    {
        return $this->nota;
    }

    public function setNota(?string $nota): static
    {
        $this->nota = $nota;

        return $this;
    }
}
