<?php

namespace App\Command;

use App\Servicio\Interfaz\RegistroUsuarioServicioInterfaz;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:crear-dueno',
    description: 'Crea un usuario con rol ROLE_DUEÑO desde la consola',
)]
class CrearDuenoCommand extends Command
{
    public function __construct(
        private readonly RegistroUsuarioServicioInterfaz $registroUsuarioServicio,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = (string) $io->ask('E-mail del dueño');
        $nombre = (string) $io->ask('Nombre del dueño');
        $password = (string) $io->askHidden('Contraseña del dueño');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('El formato debe ser un e-mail válido.');

            return Command::FAILURE;
        }

        if (!preg_match('/^[a-zA-Z0-9]+$/', $password)) {
            $io->error('La contraseña debe tener formato alfanumérico.');

            return Command::FAILURE;
        }

        if (!preg_match('/^[\p{L}\s]+$/u', $nombre)) {
            $io->error('El nombre solo debe contener letras.');

            return Command::FAILURE;
        }

        try {
            $this->registroUsuarioServicio->registrarDueno($email, $nombre, $password);
            $io->success('Dueño creado correctamente con ROLE_DUEÑO.');

            return Command::SUCCESS;
        } catch (\DomainException $e) {
            $io->error($e->getMessage());

            return Command::FAILURE;
        }
    }
}