<?php
class Cliente {
    // Campos privados de clase
    private $idCliente;
    private $nombre;
    private $apellido;  // Propiedad faltante
    private $direccion;
    private $telefono;
    private $email;
    private $fechaRegistro;
    private $fechaNacimiento;

    // Métodos de encapsulamiento para ID de cliente
    public function getIdCliente() {
        return $this->idCliente;
    }

    public function setIdCliente($idCliente) {
        if (is_numeric($idCliente)) {
            $this->idCliente = $idCliente;
        } else {
            throw new Exception("El ID del cliente debe ser numérico.");
        }
    }

    // Métodos de encapsulamiento para el nombre
    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        if (!empty($nombre)) {
            $this->nombre = $nombre;
        } else {
            throw new Exception("El nombre del cliente no puede estar vacío.");
        }
    }

    // Métodos de encapsulamiento para el apellido
    public function getApellido() {
        return $this->apellido;
    }

    public function setApellido($apellido) {
        if (!empty($apellido)) {
            $this->apellido = $apellido;
        } else {
            throw new Exception("El apellido del cliente no puede estar vacío.");
        }
    }

    // Métodos para Dirección
    public function getDireccion() {
        return $this->direccion;
    }

    public function setDireccion($direccion) {
        if (!empty($direccion)) {
            $this->direccion = $direccion;
        } else {
            throw new Exception("La dirección no puede estar vacía.");
        }
    }

    // Métodos para Teléfono
    public function getTelefono() {
        return $this->telefono;
    }

    public function setTelefono($telefono) {
        // Expresión regular para validar el teléfono
        if (preg_match('/^\+?\d{1,4}?[-.\s]?\(?\d{1,3}?\)?[-.\s]?\d{1,4}[-.\s]?\d{1,4}[-.\s]?\d{1,9}$/', $telefono)) {
            $this->telefono = $telefono;
        } else {
            throw new Exception("El teléfono no tiene un formato válido.");
        }
    }

    // Métodos para el correo electrónico
    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->email = $email;
        } else {
            throw new Exception("El correo electrónico no es válido.");
        }
    }

    // Métodos para la fecha de registro
    public function getFechaRegistro() {
        return $this->fechaRegistro;
    }

    public function setFechaRegistro($fechaRegistro) {
        if (strtotime($fechaRegistro)) {
            $this->fechaRegistro = $fechaRegistro;
        } else {
            throw new Exception("La fecha de registro no es válida.");
        }
    }

    // Métodos para la fecha de nacimiento
    public function getFechaNacimiento() {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento($fechaNacimiento) {
        if (strtotime($fechaNacimiento)) {
            $this->fechaNacimiento = $fechaNacimiento;
        } else {
            throw new Exception("La fecha de nacimiento no es válida.");
        }
    }
}
?>
