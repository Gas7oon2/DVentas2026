<?php

namespace App\Repository;

use App\Entity\DetalleVenta;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DetalleVenta>
 */
class DetalleVentaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DetalleVenta::class);
    }
    /**
     * @return \App\Entity\DetalleVenta[]
     */
    public function buscarPorRangoYClasificacion(
        \DateTimeInterface $desde,
        \DateTimeInterface $hasta,
        array $clasificaciones,
        ?int $categoriaId = null,
        ?string $nombreProducto = null
    ): array {
        $qb = $this->createQueryBuilder('d')
            ->join('d.venta', 'v')
            ->join('d.productoServicio', 'p')
            ->leftJoin('p.categoria', 'c')
            ->andWhere('v.estado = :estado')
            ->andWhere('v.fechaHora >= :desde')
            ->andWhere('v.fechaHora <= :hasta')
            ->andWhere('d.clasificacionReporte IN (:clasificaciones)')
            ->setParameter('estado', 'ACTIVA')
            ->setParameter('desde', $desde)
            ->setParameter('hasta', $hasta)
            ->setParameter('clasificaciones', $clasificaciones)
            ->orderBy('v.fechaHora', 'DESC');

        if ($categoriaId !== null && $categoriaId > 0) {
            $qb->andWhere('c.id = :catId')
               ->setParameter('catId', $categoriaId);
        }

        if ($nombreProducto !== null && trim($nombreProducto) !== '') {
            $qb->andWhere('LOWER(p.nombre) LIKE :nombre')
               ->setParameter('nombre', '%' . mb_strtolower(trim($nombreProducto)) . '%');
        }

        return $qb->getQuery()->getResult();
    }

//    /**
//     * @return DetalleVenta[] Returns an array of DetalleVenta objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('d.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?DetalleVenta
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
