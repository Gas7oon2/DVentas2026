<?php

namespace App\Repository;

use App\Entity\EgresoCaja;
use App\Entity\Turno;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EgresoCaja>
 */
class EgresoCajaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EgresoCaja::class);
    }

    /**
     * @return EgresoCaja[]
     */
    public function listarPorTurno(Turno $turno): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.turno = :turno')
            ->setParameter('turno', $turno)
            ->orderBy('e.fechaHora', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function guardar(EgresoCaja $egreso, bool $flush = true): void
    {
        $this->getEntityManager()->persist($egreso);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function eliminar(EgresoCaja $egreso, bool $flush = true): void
    {
        $this->getEntityManager()->remove($egreso);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}

