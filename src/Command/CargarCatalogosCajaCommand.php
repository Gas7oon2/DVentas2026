<?php

namespace App\Command;

use App\Entity\TipoEgreso;
use App\Entity\TipoIngreso;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:cargar-catalogos-caja',
    description: 'Carga los tipos de egreso y tipos de ingreso iniciales en la base de datos',
)]
class CargarCatalogosCajaCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $tiposEgreso = [
            ['nombre' => 'Pago a proveedor', 'requiereFactura' => true],
            ['nombre' => 'Pago a proveedor sin factura', 'requiereFactura' => false],
            ['nombre' => 'Pago a empleado', 'requiereFactura' => false],
            ['nombre' => 'Retiro de dinero', 'requiereFactura' => false],
            ['nombre' => 'Gasto extra', 'requiereFactura' => false],
        ];

        foreach ($tiposEgreso as $item) {
            $existente = $this->em->getRepository(TipoEgreso::class)->findOneBy(['nombre' => $item['nombre']]);
            if (!$existente) {
                $tipo = new TipoEgreso();
                $tipo->setNombre($item['nombre']);
                $tipo->setRequiereFactura($item['requiereFactura']);
                $this->em->persist($tipo);
            }
        }

        $tiposIngreso = ['Sube', 'Carga Virtual', 'Efectivo'];

        foreach ($tiposIngreso as $nombre) {
            $existente = $this->em->getRepository(TipoIngreso::class)->findOneBy(['nombre' => $nombre]);
            if (!$existente) {
                $tipo = new TipoIngreso();
                $tipo->setNombre($nombre);
                $this->em->persist($tipo);
            }
        }

        $this->em->flush();
        $io->success('Catálogos de Tipos de Egreso y Tipos de Ingreso cargados correctamente.');

        return Command::SUCCESS;
    }
}
