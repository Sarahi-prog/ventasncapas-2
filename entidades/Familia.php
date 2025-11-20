<?php
class Familia {
    // Campos privados de clase
    private $idfamilia;
    private $nombre;
    private $descripcion;

    // Métodos de encapsulamiento (getters y setters)

    // Getter y Setter para idfamilia
    public function getIdFamilia() {
        return $this->idfamilia;
    }

    public function setIdFamilia($idfamilia) {
        $this->idfamilia = $idfamilia;
    }

    ///////////////////////////////

    // Getter y Setter para nombre
    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    ///////////////////////////////

    // Getter y Setter para descripcion
    public function getDescripcion() {
        return $this->descripcion;
    }

    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion;
    }
}
?>
