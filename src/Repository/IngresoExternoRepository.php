<?php

namespace App\Repository;

use App\Entity\IngresoExterno;
use App\Entity\Turno;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<IngresoExterno>
 */
class IngresoExternoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, IngresoExterno::class);
    }

    /**
     * @return IngresoExterno[]
     */
    public function listarPorTurno(Turno $turno): array
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.turno = :turno')
            ->setParameter('turno', $turno)
            ->orderBy('i.fechaHora', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function guardar(IngresoExterno $ingreso, bool $flush = true): void
    {
        $this->getEntityManager()->persist($ingreso);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function eliminar(IngresoExterno $ingreso, bool $flush = true): void
    {
        $this->getEntityManager()->remove($ingreso);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}

