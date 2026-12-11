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

    public function tienePagoAEmpleados(\App\Entity\Turno $turno): bool
    {
        $cantidad = (int) $this->getEntityManager()->createQueryBuilder()
            ->select('COUNT(e.id)')
            ->from('App\Entity\EgresoCaja', 'e')
            ->join('e.tipoEgreso', 'te')
            ->andWhere('e.turno = :turno')
            ->andWhere('LOWER(te.nombre) LIKE :patron')
            ->setParameter('turno', $turno)
            ->setParameter('patron', '%empleado%')
            ->getQuery()
            ->getSingleScalarResult();

        return $cantidad > 0;
    }

    public function guardar(Turno $turno, bool $flush = true): void
    {
        $this->getEntityManager()->persist($turno);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

        /**
     * Lista los turnos cerrados de una fecha puntual, indexados por numeroTurno (1..4).
     * @return array<int, \App\Entity\Turno>
     */
    public function listarCerradosPorFecha(\DateTimeInterface $fecha): array
    {
        $turnos = $this->createQueryBuilder('t')
            ->andWhere('t.fecha = :fecha')
            ->andWhere('t.estado = :estado')
            ->setParameter('fecha', $fecha->format('Y-m-d'))
            ->setParameter('estado', 'CERRADO')
            ->orderBy('t.numeroTurno', 'ASC')
            ->getQuery()
            ->getResult();

        $indexados = [];
        foreach ($turnos as $turno) {
            $indexados[(int) $turno->getNumeroTurno()] = $turno;
        }

        return $indexados;
    }

    /**
     * Busca turnos cerrados por una lista de IDs ordenados cronológicamente (RN03).
     * @param int[] $ids
     * @return \App\Entity\Turno[]
     */
    public function buscarCerradosPorIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        return $this->createQueryBuilder('t')
            ->andWhere('t.id IN (:ids)')
            ->andWhere('t.estado = :estado')
            ->setParameter('ids', $ids)
            ->setParameter('estado', 'CERRADO')
            ->orderBy('t.fecha', 'ASC')
            ->addOrderBy('t.numeroTurno', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
