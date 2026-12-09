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

    /**
     * @return Categoria[]
     */
    public function listarActivasConProductos(): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.productoServicios', 'p', 'WITH', 'p.activo = :activoProd')
            ->addSelect('p')
            ->andWhere('c.activo = :activoCat')
            ->setParameter('activoProd', true)
            ->setParameter('activoCat', true)
            ->orderBy('c.nombre', 'ASC')
            ->addOrderBy('p.nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function tieneProductosConStock(Categoria $categoria): bool
    {
        $cantidad = (int) $this->getEntityManager()->createQueryBuilder()
            ->select('COUNT(p.id)')
            ->from('App\Entity\ProductoServicio', 'p')
            ->andWhere('p.categoria = :categoria')
            ->andWhere('p.activo = :activo')
            ->andWhere('p.cantidadActual > 0')
            ->setParameter('categoria', $categoria)
            ->setParameter('activo', true)
            ->getQuery()
            ->getSingleScalarResult();

        return $cantidad > 0;
    }
}

