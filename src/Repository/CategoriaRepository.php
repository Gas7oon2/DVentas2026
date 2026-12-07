<?php

namespace App\Repository;

use App\Entity\Categoria;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Categoria>
 */
class CategoriaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Categoria::class);
    }

    /**
     * @return Categoria[]
     */
    public function listarActivas(): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.activo = :activo')
            ->setParameter('activo', true)
            ->orderBy('c.nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function existeNombre(string $nombre): bool
    {
        $cantidad = (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->andWhere('LOWER(c.nombre) = LOWER(:nombre)')
            ->setParameter('nombre', trim($nombre))
            ->getQuery()
            ->getSingleScalarResult();

        return $cantidad > 0;
    }

    public function guardar(Categoria $categoria, bool $flush = true): void
    {
        $this->getEntityManager()->persist($categoria);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}

