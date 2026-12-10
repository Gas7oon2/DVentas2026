<?php

namespace App\Repository;

use App\Entity\DetalleVenta;
use App\Entity\MovimientoStock;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MovimientoStock>
 */
class MovimientoStockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MovimientoStock::class);
    }

    public function buscarPorDetalleVenta(DetalleVenta $detalle): ?MovimientoStock
    {
        return $this->findOneBy(['detalleVenta' => $detalle]);
    }

    public function guardar(MovimientoStock $movimiento, bool $flush = true): void
    {
        $this->getEntityManager()->persist($movimiento);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function eliminar(MovimientoStock $movimiento, bool $flush = true): void
    {
        $this->getEntityManager()->remove($movimiento);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @return MovimientoStock[]
     */
    public function listarPorTurno(\App\Entity\Turno $turno, int $limite = 20): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.turno = :turno')
            ->setParameter('turno', $turno)
            ->orderBy('m.fechaHora', 'DESC')
            ->setMaxResults($limite)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return \App\Entity\MovimientoStock[]
     */
    public function buscarSalidasPorRangoYMotivo(
        \DateTimeInterface $desde,
        \DateTimeInterface $hasta,
        string $tipoMovimiento,
        ?int $categoriaId = null,
        ?string $nombreProducto = null
    ): array {
        $qb = $this->createQueryBuilder('m')
            ->join('m.productoServicio', 'p')
            ->leftJoin('p.categoria', 'c')
            ->andWhere('m.fechaHora >= :desde')
            ->andWhere('m.fechaHora <= :hasta')
            ->andWhere('m.tipoMovimiento = :tipoMov')
            ->setParameter('desde', $desde)
            ->setParameter('hasta', $hasta)
            ->setParameter('tipoMov', $tipoMovimiento)
            ->orderBy('m.fechaHora', 'DESC');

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
}
