<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Digital TECSUP</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="header">
        <h1>Biblioteca Digital TECSUP</h1>
    </div>

    <div class="container">
        <a href="agregar.php" class="btn-agregar">+ Agregar Libro</a>

        <table>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Año</th>
                <th>Editorial</th>
                <th>Especialidad</th>
                <th>Acciones</th>
            </tr>

            <?php
            $stmt = $conexion->prepare("SELECT id, titulo, autor, anio, editorial, especialidad, url FROM libros");
            $stmt->execute();
            $resultado = $stmt->get_result();

            while ($libro = $resultado->fetch_assoc()) {
                echo "<tr>
                    <td>{$libro['titulo']}</td>
                    <td>{$libro['autor']}</td>
                    <td>{$libro['anio']}</td>
                    <td>{$libro['editorial']}</td>
                    <td>{$libro['especialidad']}</td>
                    <td class='acciones'>
                        <a href='{$libro['url']}' target='_blank' class='btn btn-leer'>Leer libro</a>
                        <a href='editar.php?id={$libro['id']}' class='btn btn-editar'>Editar</a>
                        <a href='eliminar.php?id={$libro['id']}' class='btn btn-eliminar' onclick='return confirm(\"Eliminar este libro?\")'>Eliminar</a>
                    </td>
                </tr>";
            }
            $stmt->close();
            ?>
        </table>
    </div>
</body>
</html>