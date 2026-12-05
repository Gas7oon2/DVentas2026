<?php

namespace App\Repository;

use App\Entity\Turno;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Turno>
 */
class TurnoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Turno::class);
    }

    /**
     * Busca si hay un turno abierto en curso (RN01 CU:03).
     */
    public function buscarTurnoEnCurso(): ?Turno
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.estado = :estado')
            ->setParameter('estado', 'ABIERTO')
            ->orderBy('t.horaApertura', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Cuenta cuántos turnos se abrieron en una fecha dada para asignar numero_turno (1..4).
     */
    public function contarTurnosPorFecha(\DateTimeInterface $fecha): int
    {
        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.fecha = :fecha')
            ->setParameter('fecha', $fecha->format('Y-m-d'))
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Verifica si el turno tiene ventas registradas (RN07 CU:04).
     */
    public function tieneVentasRegistradas(Turno $turno): bool
    {
        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(v.id)')
            ->innerJoin('t.ventas', 'v')
            ->andWhere('t.id = :turnoId')
            ->setParameter('turnoId', $turno->getId())
            ->getQuery()
            ->getSingleScalarResult() > 0;
    }

    public function guardar(Turno $turno, bool $flush = true): void
    {
        $this->getEntityManager()->persist($turno);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
