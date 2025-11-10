<?php
require_once 'classes/Biblioteca.php';
$biblioteca = new Biblioteca();

// Control de acciones (Agregar, Eliminar, Prestar, Retornar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] === 'agregar') {
        $biblioteca->agregarLibro($_POST['titulo'], $_POST['autor'], $_POST['categoria']);
    } elseif ($_POST['accion'] === 'eliminar') {
        $biblioteca->eliminarLibro($_POST['id']);
    } elseif ($_POST['accion'] === 'prestar') {
        $biblioteca->prestarLibro($_POST['id']);
    } elseif ($_POST['accion'] === 'retornar') {
        $biblioteca->devolverLibro($_POST['id']);
    }
}

// Cargar libros desde la base de datos
$libros = $biblioteca->listarLibros();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bibliotech 📚</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>📚 Sistema de Gestión de Libros — Bibliotech</h1>

    <!-- Formulario para agregar libros -->
    <form class="agregar-form" method="POST">
        <input type="hidden" name="accion" value="agregar">
        <input type="text" name="titulo" placeholder="Título del libro" required>
        <input type="text" name="autor" placeholder="Autor" required>
        <input type="text" name="categoria" placeholder="Categoría">
        <button type="submit" class="btn-prestar">Agregar Libro</button>
    </form>

    <!-- Tabla de libros -->
    <table>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Categoría</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($libros as $libro): ?>
            <tr>
                <td><?= $libro->id ?></td>
                <td><?= htmlspecialchars($libro->titulo) ?></td>
                <td><?= htmlspecialchars($libro->autor) ?></td>
                <td><?= htmlspecialchars($libro->categoria) ?></td>
                <td class="estado <?= $libro->disponible ? 'disponible' : 'prestado' ?>">
                    <?= $libro->disponible ? '✅ Disponible' : '❌ Prestado' ?>
                </td>
                <td>
                    <!-- Botón dinámico -->
                    <form method="POST" style="display:inline;">
                        <?php if ($libro->disponible): ?>
                            <input type="hidden" name="accion" value="prestar">
                            <input type="hidden" name="id" value="<?= $libro->id ?>">
                            <button type="submit" class="btn-prestar">Prestar</button>
                        <?php else: ?>
                            <input type="hidden" name="accion" value="retornar">
                            <input type="hidden" name="id" value="<?= $libro->id ?>">
                            <button type="submit" class="btn-retornar">Retornar</button>
                        <?php endif; ?>
                    </form>

                    <!-- Botón eliminar -->
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id" value="<?= $libro->id ?>">
                        <button type="submit" class="btn-eliminar">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="footer">
        Desarrollado con 💕 por Wendy Hernández — Proyecto Bibliotech
    </div>
</body>
</html>
