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
}
