<?php

namespace App\Repository;

use App\Entity\TipoIngreso;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TipoIngreso>
 */
class TipoIngresoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TipoIngreso::class);
    }

    /**
     * @return TipoIngreso[]
     */
    public function listarTodos(): array
    {
        return $this->createQueryBuilder('ti')
            ->orderBy('ti.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}

