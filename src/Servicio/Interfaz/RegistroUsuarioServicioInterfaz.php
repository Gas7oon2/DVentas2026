<?php

namespace App\Servicio\Interfaz;

use App\Entity\Usuario;

interface RegistroUsuarioServicioInterfaz
{
    public function registrarEmpleado(Usuario $usuario, string $plainPassword): Usuario;

    public function registrarDueno(string $email, string $nombre, string $plainPassword): Usuario;
}