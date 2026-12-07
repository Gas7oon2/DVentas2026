<?php

namespace App\Repository;

use App\Entity\ProductoServicio;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ProductoServicio>
 */
class ProductoServicioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProductoServicio::class);
    }

    public function existeNombre(string $nombre): bool
    {
        $cantidad = (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->andWhere('LOWER(p.nombre) = LOWER(:nombre)')
            ->setParameter('nombre', trim($nombre))
            ->getQuery()
            ->getSingleScalarResult();

        return $cantidad > 0;
    }

    public function existeCodigo(string $codigo): bool
    {
        $cantidad = (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->andWhere('p.codigo = :codigo')
            ->setParameter('codigo', trim($codigo))
            ->getQuery()
            ->getSingleScalarResult();

        return $cantidad > 0;
    }

    public function buscarPorCodigo(string $codigo): ?ProductoServicio
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.codigo = :codigo')
            ->andWhere('p.activo = :activo')
            ->setParameter('codigo', trim($codigo))
            ->setParameter('activo', true)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function guardar(ProductoServicio $producto, bool $flush = true): void
    {
        $this->getEntityManager()->persist($producto);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}

