<?php

namespace App\Repository;

use App\Entity\Turno;
use App\Entity\Venta;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Venta>
 */
class VentaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Venta::class);
    }

    /**
     * @return Venta[]
     */
    public function listarActivasPorTurno(Turno $turno): array
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.turno = :turno')
            ->andWhere('v.estado = :estado')
            ->setParameter('turno', $turno)
            ->setParameter('estado', 'ACTIVA')
            ->orderBy('v.fechaHora', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function guardar(Venta $venta, bool $flush = true): void
    {
        $this->getEntityManager()->persist($venta);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
