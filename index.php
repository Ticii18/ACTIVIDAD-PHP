
<?php
session_start();
if (isset($_POST['reiniciar'])) {
    $_SESSION['alumnos'] = [];
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos</title>
</head>
<body>
    <?php
    if (!isset($_SESSION['alumnos'])) {
        $_SESSION['alumnos'] = [];
    }
    if (count($_SESSION['alumnos']) < 10) {
    ?>
        <form method="post" action="actividad2.php">
            <input type="text" name="nombre" id="nombre" placeholder="Ingrese su nombre" required>
            <input type="text" name="dni" id="dni" placeholder="DNI" required>
            <input type="number" name="parcial1" min="0" max="10" placeholder="Nota Parcial 1" required>
            <input type="number" name="parcial2" min="0" max="10" placeholder="Nota Parcial 2" required>
            <input type="number" name="asistencias" min="0" max="40" placeholder="Asistencias (0-40)" required>
            <button type="submit">Agregar alumno</button>
        </form>
    <?php
    } else {
        echo '<p>Ya se ingresaron 10 alumnos.</p>';
        echo '<form method="post"><button type="submit" name="reiniciar" value="1">Reiniciar lista</button></form>';
    }

    if (isset($_POST['reiniciar'])) {
        $_SESSION['alumnos'] = [];
        header('Location: index.php');
        exit();
    }

    if (!empty($_SESSION['alumnos'])) {
        echo '<h3>Alumnos ingresados:</h3>';
        echo '<table border="1" cellpadding="5"><tr><th>Nombre</th><th>DNI</th><th>Parcial 1</th><th>Parcial 2</th><th>Asistencias</th><th>Porcentaje</th><th>Estado</th></tr>';
        foreach ($_SESSION['alumnos'] as $alumno) {
            if (!is_array($alumno)) continue;
            $nombre = htmlspecialchars($alumno['nombre']);
            $dni = htmlspecialchars($alumno['dni']);
            $p1 = htmlspecialchars($alumno['parcial1']);
            $p2 = htmlspecialchars($alumno['parcial2']);
            $asis = htmlspecialchars($alumno['asistencias']);
            $porc = ($alumno['asistencias']/40)*100;
            if ($p1 >= 8 && $p2 >= 8 && $porc >= 80) {
                $estado = "alumno regular: $dni";
            } elseif ($p1 >= 8 && $p2 >= 8 && $porc < 80) {
                $estado = "debe realizar clases de apoyo: $dni";
            } elseif (($p1 < 8 || $p2 < 8) && $porc >= 80) {
                $estado = "debe recuperar un parcial: $dni";
            } else {
                $estado = "Alumno libre: $dni";
            }
            echo "<tr><td>$nombre</td><td>$dni</td><td>$p1</td><td>$p2</td><td>$asis</td><td>".round($porc,1)."%</td><td>$estado</td></tr>";
        }
        echo '</table>';
    }
    ?>
</body>
</html>