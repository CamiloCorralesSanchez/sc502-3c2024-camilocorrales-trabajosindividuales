<?php
// Práctica Programada #3 – Estado de cuenta de tarjeta de crédito

const TASA_INTERES = 0.026;   // 2.6 %
const TASA_CASHBACK = 0.001;  // 0.1 %

$transacciones = [];

function registrarTransaccion($id, $descripcion, $monto)
{
    global $transacciones;
    array_push($transacciones, [
        'id' => $id,
        'descripcion' => $descripcion,
        'monto' => $monto,
    ]);
}

function formatoMonto($monto)
{
    return '$' . number_format($monto, 2, '.', ',');
}

function generarEstadoDeCuenta()
{
    global $transacciones;

    $montoContado = 0;
    foreach ($transacciones as $t) {
        $montoContado += $t['monto'];
    }

    $montoConInteres = $montoContado * (1 + TASA_INTERES);
    $cashback = $montoContado * TASA_CASHBACK;
    $montoFinal = $montoConInteres - $cashback;

    $linea = str_repeat('=', 60) . "\n";
    $texto = $linea;
    $texto .= "ESTADO DE CUENTA - TARJETA DE CREDITO\n";
    $texto .= $linea;
    $texto .= sprintf("%-6s %-35s %15s\n", 'ID', 'Descripcion', 'Monto');
    $texto .= str_repeat('-', 60) . "\n";
    foreach ($transacciones as $t) {
        $texto .= sprintf("%-6s %-35s %15s\n", $t['id'], $t['descripcion'], formatoMonto($t['monto']));
    }
    $texto .= str_repeat('-', 60) . "\n";
    $texto .= sprintf("%-42s %15s\n", 'Monto total de contado:', formatoMonto($montoContado));
    $texto .= sprintf("%-42s %15s\n", 'Monto total con interes (2.6%):', formatoMonto($montoConInteres));
    $texto .= sprintf("%-42s %15s\n", 'Cash back (0.1% del contado):', formatoMonto($cashback));
    $texto .= sprintf("%-42s %15s\n", 'Monto final a pagar:', formatoMonto($montoFinal));
    $texto .= $linea;

    // Archivo de texto permanente
    file_put_contents(__DIR__ . '/estado_cuenta.txt', $texto);

    return $texto;
}

registrarTransaccion(1, 'Supermercado', 45000.50);
registrarTransaccion(2, 'Gasolinera', 25000.00);
registrarTransaccion(3, 'Restaurante', 18750.75);
registrarTransaccion(4, 'Suscripcion streaming', 7500.00);
registrarTransaccion(5, 'Farmacia', 12300.25);

$estadoDeCuenta = generarEstadoDeCuenta();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estado de cuenta</title>
</head>
<body>
    <pre><?= htmlspecialchars($estadoDeCuenta) ?></pre>
    <p>El estado de cuenta también se guardó en <strong>estado_cuenta.txt</strong>.</p>
</body>
</html>
