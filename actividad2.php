

<?php
session_start();

if (!isset($_SESSION['alumnos'])) {
    $_SESSION['alumnos'] = [];
}

if (
    isset($_POST['nombre'], $_POST['dni'], $_POST['parcial1'], $_POST['parcial2'], $_POST['asistencias'])
    && count($_SESSION['alumnos']) < 10
) {
    $nombre = trim($_POST['nombre']);
    $dni = trim($_POST['dni']);
    $parcial1 = (int)$_POST['parcial1'];
    $parcial2 = (int)$_POST['parcial2'];
    $asistencias = (int)$_POST['asistencias'];
    if ($nombre !== "" && $dni !== "" && $parcial1 >= 0 && $parcial2 >= 0 && $asistencias >= 0) {
        $_SESSION['alumnos'][] = [
            'nombre' => $nombre,
            'dni' => $dni,
            'parcial1' => $parcial1,
            'parcial2' => $parcial2,
            'asistencias' => $asistencias
        ];
    }
}

header('Location: index.php');
exit();

