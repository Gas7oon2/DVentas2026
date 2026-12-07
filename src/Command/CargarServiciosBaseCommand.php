<?php

namespace App\Command;

use App\Entity\ProductoServicio;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:cargar-servicios-base',
    description: 'Precarga los servicios Carga SUBE y Carga Virtual en producto_servicio',
)]
class CargarServiciosBaseCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $servicios = [
            ['codigo' => '1001', 'nombre' => 'Carga SUBE'],
            ['codigo' => '1002', 'nombre' => 'Carga Virtual'],
        ];

        foreach ($servicios as $item) {
            $existente = $this->em->getRepository(ProductoServicio::class)->findOneBy(['codigo' => $item['codigo']]);
            if (!$existente) {
                $servicio = new ProductoServicio();
                $servicio->setCodigo($item['codigo']);
                $servicio->setNombre($item['nombre']);
                $servicio->setTipo('SERVICIO');
                $servicio->setActivo(true);
                $this->em->persist($servicio);
            }
        }

        $this->em->flush();
        $io->success('Servicios base (Carga SUBE: 1001, Carga Virtual: 1002) cargados correctamente.');

        return Command::SUCCESS;
    }
}
