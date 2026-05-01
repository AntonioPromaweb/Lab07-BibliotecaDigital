<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Libro</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="header">
        <h1>Biblioteca Digital TECSUP</h1>
    </div>

    <div class="container">
        <h2>Agregar Nuevo Libro</h2>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo       = $_POST['titulo'];
            $autor        = $_POST['autor'];
            $anio         = $_POST['anio'];
            $editorial    = $_POST['editorial'];
            $especialidad = $_POST['especialidad'];
            $url          = $_POST['url'];

            $stmt = $conexion->prepare(
                "INSERT INTO libros (titulo, autor, anio, editorial, especialidad, url) VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("ssisss", $titulo, $autor, $anio, $editorial, $especialidad, $url);

            if ($stmt->execute()) {
                echo "<p class='exito'>Libro agregado correctamente.</p>";
            } else {
                echo "<p class='error'>Error: " . $stmt->error . "</p>";
            }
            $stmt->close();
        }
        ?>

        <form method="POST" class="formulario">
            <label>Título</label>
            <input type="text" name="titulo" required>

            <label>Autor</label>
            <input type="text" name="autor" required>

            <label>Año</label>
            <input type="number" name="anio" required>

            <label>Editorial</label>
            <input type="text" name="editorial">

            <label>Especialidad</label>
            <input type="text" name="especialidad">

            <label>URL del libro</label>
            <input type="url" name="url" required>

            <div class="form-botones">
                <button type="submit" class="btn btn-guardar">Guardar</button>
                <a href="index.php" class="btn btn-volver">Volver</a>
            </div>
        </form>
    </div>
</body>
</html>