<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php'; 
    
    class LCliente implements ICliente {

        public function cargar() {
            $db = new DB();       
            $cn = $db->conectar();  
            $sql = "SELECT * FROM cliente";  
            $ps = $cn->prepare($sql);  
            $ps->execute();  
            $filas = $ps->fetchAll();  

            $clientes = array();  

            foreach ($filas as $f) {
                $cli = new Cliente();

                // Ajusta los índices según el orden real de tus columnas en la BD
                $cli->setIdCliente($f[0]);
                $cli->setNombre($f[1]);
                $cli->setApellido($f[2]);
                $cli->setDireccion($f[3]);
                $cli->setTelefono($f[4]);
                $cli->setEmail($f[5]);
                $cli->setFechaRegistro($f[6]);
                $cli->setFechaNacimiento($f[7]);

                array_push($clientes, $cli);
            }

            return $clientes; 
        }

        public function guardar(Cliente $cliente) {

            $db = new DB();
            $cn = $db->conectar();

            $sql = "INSERT INTO cliente 
                    (nombre, descripcion, direccion, telefono, email, fecha_registro, fecha_nacimiento)
                    VALUES 
                    (:nom, :des, :dir, :tel, :ema, :fre, :fna)";

            $ps = $cn->prepare($sql);

            $ps->bindParam(':nom', $cliente->getNombre());
            $ps->bindParam(':des', $cliente->getApellido());
            $ps->bindParam(':dir', $cliente->getDireccion());
            $ps->bindParam(':tel', $cliente->getTelefono());
            $ps->bindParam(':ema', $cliente->getEmail());
            $ps->bindParam(':fre', $cliente->getFechaRegistro());
            $ps->bindParam(':fna', $cliente->getFechaNacimiento());

            $ps->execute();
        }
    }
?>
