<?php
require_once 'Database.php';
require_once 'Libro.php';

class Biblioteca {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function agregarLibro($titulo, $autor, $categoria) {
        $stmt = $this->conn->prepare("INSERT INTO libros (titulo, autor, categoria) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $titulo, $autor, $categoria);
        return $stmt->execute();
    }

    public function editarLibro($id, $titulo, $autor, $categoria) {
        $stmt = $this->conn->prepare("UPDATE libros SET titulo=?, autor=?, categoria=? WHERE id=?");
        $stmt->bind_param("sssi", $titulo, $autor, $categoria, $id);
        return $stmt->execute();
    }

    public function eliminarLibro($id) {
        $stmt = $this->conn->prepare("DELETE FROM libros WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function listarLibros() {
        $resultado = $this->conn->query("SELECT * FROM libros");
        $libros = [];
        while ($row = $resultado->fetch_assoc()) {
            $libros[] = new Libro($row['id'], $row['titulo'], $row['autor'], $row['categoria'], $row['disponible']);
        }
        return $libros;
    }

    public function buscarLibro($criterio) {
        $stmt = $this->conn->prepare("SELECT * FROM libros WHERE titulo LIKE ? OR autor LIKE ? OR categoria LIKE ?");
        $like = "%$criterio%";
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $libros = [];
        while ($row = $resultado->fetch_assoc()) {
            $libros[] = new Libro($row['id'], $row['titulo'], $row['autor'], $row['categoria'], $row['disponible']);
        }
        return $libros;
    }

    public function prestarLibro($id) {
        $stmt = $this->conn->prepare("UPDATE libros SET disponible = FALSE WHERE id = ? AND disponible = TRUE");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function devolverLibro($id) {
        $stmt = $this->conn->prepare("UPDATE libros SET disponible = TRUE WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    
}
?>
