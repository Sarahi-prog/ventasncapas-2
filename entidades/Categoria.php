<?php
class Categoria {

    private $idCategoria;
    private $nombre;
    private $idfamilia;

    // Getter y Setter para idCategoria
    public function getIdCategoria() {
        return $this->idCategoria;
    }

    public function setIdCategoria($idCategoria) {
        $this->idCategoria = $idCategoria;
    }

    // Getter y Setter para nombre
    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    // Getter y Setter para idfamilia
    public function getIdFamilia() {
        return $this->idfamilia;  // Devuelves el valor correcto de la propiedad
    }

    public function setIdFamilia($idfamilia) {
        $this->idfamilia = $idfamilia;  // Asignas correctamente el valor
    }

    public function getBorrar() {
        return $this->borrar;
    }

    public function setBorrar($borrar) {
        $this->borrar = $borrar;
    }

}
?>
