<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Libro</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="header">
        <h1>Biblioteca Digital TECSUP</h1>
    </div>

    <div class="container">
        <h2>Editar Libro</h2>

        <?php
        $id = intval($_GET['id']);

        $stmt = $conexion->prepare("SELECT * FROM libros WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $libro = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo       = $_POST['titulo'];
            $autor        = $_POST['autor'];
            $anio         = $_POST['anio'];
            $editorial    = $_POST['editorial'];
            $especialidad = $_POST['especialidad'];
            $url          = $_POST['url'];

            $stmt = $conexion->prepare(
                "UPDATE libros SET titulo=?, autor=?, anio=?, editorial=?, especialidad=?, url=? WHERE id=?"
            );
            $stmt->bind_param("ssisssi", $titulo, $autor, $anio, $editorial, $especialidad, $url, $id);

            if ($stmt->execute()) {
                echo "<p class='exito'>Libro actualizado correctamente.</p>";
                header("refresh:2; url=index.php");
            } else {
                echo "<p class='error'>Error: " . $stmt->error . "</p>";
            }
            $stmt->close();
        }
        ?>

        <form method="POST" class="formulario">
            <label>Título</label>
            <input type="text" name="titulo" value="<?= htmlspecialchars($libro['titulo']) ?>" required>

            <label>Autor</label>
            <input type="text" name="autor" value="<?= htmlspecialchars($libro['autor']) ?>" required>

            <label>Año</label>
            <input type="number" name="anio" value="<?= $libro['anio'] ?>" required>

            <label>Editorial</label>
            <input type="text" name="editorial" value="<?= htmlspecialchars($libro['editorial']) ?>">

            <label>Especialidad</label>
            <input type="text" name="especialidad" value="<?= htmlspecialchars($libro['especialidad']) ?>">

            <label>URL del libro</label>
            <input type="url" name="url" value="<?= htmlspecialchars($libro['url']) ?>" required>

            <div class="form-botones">
                <button type="submit" class="btn btn-guardar">Actualizar</button>
                <a href="index.php" class="btn btn-volver">Volver</a>
            </div>
        </form>
    </div>
</body>
</html>