<?php

namespace App\Entity;

use App\Repository\TurnoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TurnoRepository::class)]
class Turno
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuario $usuario = null;

    #[ORM\Column(length: 150)]
    private ?string $nombresResponsables = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $fecha = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $numeroTurno = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $efectivoInicial = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $subeInicial = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $tarjetasInicial = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $cargaVirtualInicial = null;

    #[ORM\Column(length: 25)]
    private ?string $estado = 'ABIERTO';

    #[ORM\Column]
    private ?\DateTime $horaApertura = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $horaCierre = null;

    /**
     * @var Collection<int, IngresoExterno>
     */
    #[ORM\OneToMany(targetEntity: IngresoExterno::class, mappedBy: 'turno')]
    private Collection $ingresoExternos;

    /**
     * @var Collection<int, EgresoCaja>
     */
    #[ORM\OneToMany(targetEntity: EgresoCaja::class, mappedBy: 'turno')]
    private Collection $egresoCajas;

    /**
     * @var Collection<int, Venta>
     */
    #[ORM\OneToMany(targetEntity: Venta::class, mappedBy: 'turno')]
    private Collection $ventas;

    public function __construct()
    {
        $this->ingresoExternos = new ArrayCollection();
        $this->egresoCajas = new ArrayCollection();
        $this->ventas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsuario(): ?Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(?Usuario $usuario): static
    {
        $this->usuario = $usuario;

        return $this;
    }

    public function getNombresResponsables(): ?string
    {
        return $this->nombresResponsables;
    }

    public function setNombresResponsables(string $nombresResponsables): static
    {
        $this->nombresResponsables = $nombresResponsables;

        return $this;
    }

    public function getFecha(): ?\DateTime
    {
        return $this->fecha;
    }

    public function setFecha(\DateTime $fecha): static
    {
        $this->fecha = $fecha;

        return $this;
    }

    public function getNumeroTurno(): ?int
    {
        return $this->numeroTurno;
    }

    public function setNumeroTurno(int $numeroTurno): static
    {
        $this->numeroTurno = $numeroTurno;

        return $this;
    }

    public function getEfectivoInicial(): ?string
    {
        return $this->efectivoInicial;
    }

    public function setEfectivoInicial(string $efectivoInicial): static
    {
        $this->efectivoInicial = $efectivoInicial;

        return $this;
    }

    public function getSubeInicial(): ?string
    {
        return $this->subeInicial;
    }

    public function setSubeInicial(string $subeInicial): static
    {
        $this->subeInicial = $subeInicial;

        return $this;
    }

    public function getTarjetasInicial(): ?string
    {
        return $this->tarjetasInicial;
    }

    public function setTarjetasInicial(string $tarjetasInicial): static
    {
        $this->tarjetasInicial = $tarjetasInicial;

        return $this;
    }

    public function getCargaVirtualInicial(): ?string
    {
        return $this->cargaVirtualInicial;
    }

    public function setCargaVirtualInicial(string $cargaVirtualInicial): static
    {
        $this->cargaVirtualInicial = $cargaVirtualInicial;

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

    public function getHoraApertura(): ?\DateTime
    {
        return $this->horaApertura;
    }

    public function setHoraApertura(\DateTime $horaApertura): static
    {
        $this->horaApertura = $horaApertura;

        return $this;
    }

    public function getHoraCierre(): ?\DateTime
    {
        return $this->horaCierre;
    }

    public function setHoraCierre(?\DateTime $horaCierre): static
    {
        $this->horaCierre = $horaCierre;

        return $this;
    }

    /**
     * @return Collection<int, IngresoExterno>
     */
    public function getIngresoExternos(): Collection
    {
        return $this->ingresoExternos;
    }

    public function addIngresoExterno(IngresoExterno $ingresoExterno): static
    {
        if (!$this->ingresoExternos->contains($ingresoExterno)) {
            $this->ingresoExternos->add($ingresoExterno);
            $ingresoExterno->setTurno($this);
        }

        return $this;
    }

    public function removeIngresoExterno(IngresoExterno $ingresoExterno): static
    {
        if ($this->ingresoExternos->removeElement($ingresoExterno)) {
            // set the owning side to null (unless already changed)
            if ($ingresoExterno->getTurno() === $this) {
                $ingresoExterno->setTurno(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, EgresoCaja>
     */
    public function getEgresoCajas(): Collection
    {
        return $this->egresoCajas;
    }

    public function addEgresoCaja(EgresoCaja $egresoCaja): static
    {
        if (!$this->egresoCajas->contains($egresoCaja)) {
            $this->egresoCajas->add($egresoCaja);
            $egresoCaja->setTurno($this);
        }

        return $this;
    }

    public function removeEgresoCaja(EgresoCaja $egresoCaja): static
    {
        if ($this->egresoCajas->removeElement($egresoCaja)) {
            // set the owning side to null (unless already changed)
            if ($egresoCaja->getTurno() === $this) {
                $egresoCaja->setTurno(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Venta>
     */
    public function getVentas(): Collection
    {
        return $this->ventas;
    }

    public function addVenta(Venta $venta): static
    {
        if (!$this->ventas->contains($venta)) {
            $this->ventas->add($venta);
            $venta->setTurno($this);
        }

        return $this;
    }

    public function removeVenta(Venta $venta): static
    {
        if ($this->ventas->removeElement($venta)) {
            // set the owning side to null (unless already changed)
            if ($venta->getTurno() === $this) {
                $venta->setTurno(null);
            }
        }

        return $this;
    }
}
