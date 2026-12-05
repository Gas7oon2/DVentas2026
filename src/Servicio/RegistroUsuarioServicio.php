<?php

namespace App\Servicio;

use App\Entity\Usuario;
use App\Repository\UsuarioRepository;
use App\Servicio\Interfaz\RegistroUsuarioServicioInterfaz;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegistroUsuarioServicio implements RegistroUsuarioServicioInterfaz
{
    public function __construct(
        private readonly UsuarioRepository $usuarioRepository,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {}

    public function registrarEmpleado(Usuario $usuario, string $plainPassword): Usuario
    {
        $this->asegurarEmailUnico($usuario->getEmail());

        $usuario->setRoles(['ROLE_EMPLEADO']);
        $hashedPassword = $this->passwordHasher->hashPassword($usuario, $plainPassword);
        $usuario->setPassword($hashedPassword);

        $this->guardar($usuario);

        return $usuario;
    }

    public function registrarDueno(string $email, string $nombre, string $plainPassword): Usuario
    {
        $this->asegurarEmailUnico($email);

        $usuario = new Usuario();
        $usuario->setEmail($email);
        $usuario->setNombre($nombre);
        $usuario->setRoles(['ROLE_DUEÑO']);

        $hashedPassword = $this->passwordHasher->hashPassword($usuario, $plainPassword);
        $usuario->setPassword($hashedPassword);

        $this->guardar($usuario);

        return $usuario;
    }

    private function asegurarEmailUnico(?string $email): void
    {
        if ($email !== null && $this->usuarioRepository->findOneBy(['email' => $email]) !== null) {
            throw new \DomainException('usuario ya existe');
        }
    }

    private function guardar(Usuario $usuario): void
    {
        $em = $this->usuarioRepository->getEntityManager();
        $em->persist($usuario);
        $em->flush();
    }
}