<?php
class Libro {
    public $id;
    public $titulo;
    public $autor;
    public $categoria;
    public $disponible;

    public function __construct($id, $titulo, $autor, $categoria, $disponible = true) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->disponible = $disponible;
    }
}
?>
