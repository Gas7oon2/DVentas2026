<?php

namespace App\Entity;

use App\Repository\ArchivoReporteGeneradoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArchivoReporteGeneradoRepository::class)]
class ArchivoReporteGenerado
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $fechaGeneracion = null;

    #[ORM\Column(length: 255)]
    private ?string $rutaArchivo = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $periodoDesde = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $periodoHasta = null;

    /**
     * @var Collection<int, Turno>
     */
    #[ORM\ManyToMany(targetEntity: Turno::class)]
    private Collection $turnos;

    public function __construct()
    {
        $this->turnos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFechaGeneracion(): ?\DateTime
    {
        return $this->fechaGeneracion;
    }

    public function setFechaGeneracion(\DateTime $fechaGeneracion): static
    {
        $this->fechaGeneracion = $fechaGeneracion;

        return $this;
    }

    public function getRutaArchivo(): ?string
    {
        return $this->rutaArchivo;
    }

    public function setRutaArchivo(string $rutaArchivo): static
    {
        $this->rutaArchivo = $rutaArchivo;

        return $this;
    }

    public function getPeriodoDesde(): ?\DateTime
    {
        return $this->periodoDesde;
    }

    public function setPeriodoDesde(\DateTime $periodoDesde): static
    {
        $this->periodoDesde = $periodoDesde;

        return $this;
    }

    public function getPeriodoHasta(): ?\DateTime
    {
        return $this->periodoHasta;
    }

    public function setPeriodoHasta(\DateTime $periodoHasta): static
    {
        $this->periodoHasta = $periodoHasta;

        return $this;
    }

    /**
     * @return Collection<int, Turno>
     */
    public function getTurnos(): Collection
    {
        return $this->turnos;
    }

    public function addTurno(Turno $turno): static
    {
        if (!$this->turnos->contains($turno)) {
            $this->turnos->add($turno);
        }

        return $this;
    }

    public function removeTurno(Turno $turno): static
    {
        $this->turnos->removeElement($turno);

        return $this;
    }
}
