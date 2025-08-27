<?php

$user= "GENERICO";
$pass="4326";
$saldo= 10000;

echo "Ingrese el PIN del usuario: ". $user;
$pass_input = trim(readline());


if ($pass_input !== $pass) {
    echo "PIN incorrecto.";
} else {
    echo "Bienvenido al cajero.";
}

echo "Bienvenidos al cajero automatico";
echo "Saldo actual: ". $saldo;

echo "¿Desea realizar otra operación? (s/n): ";
$opcion = trim(readline());

while (true) {
    echo "\nElija una opción:\n";
    echo "1. Depositar dinero\n";
    echo "2. Extraer dinero\n";
    echo "3. Consultar saldo\n";
    echo "4. Salir\n";
    echo "Opción: ";
    $opcion = trim(readline());

    if ($opcion == "1") {
        echo "Ingrese el monto a depositar: ";
        $monto = floatval(trim(readline()));
        if ($monto > 0) {
            $saldo += $monto;
            echo "Depósito exitoso. Saldo actual: $saldo\n";
        } else {
            echo "Monto inválido.\n";
        }
    } elseif ($opcion == "2") {
        echo "Ingrese el monto a extraer: ";
        $monto = floatval(trim(readline()));
        if ($monto > 0 && $monto <= $saldo) {
            $saldo -= $monto;
            echo "Extracción exitosa. Saldo actual: $saldo\n";
        } else {
            echo "Monto inválido o saldo insuficiente.\n";
        }
    } elseif ($opcion == "3") {
        echo "Saldo actual: $saldo\n";
    } elseif ($opcion == "4") {
        echo "Gracias por usar el cajero. ¡Hasta luego!\n";
        break;
    } else {
        echo "Opción inválida.\n";
    }
}

?>