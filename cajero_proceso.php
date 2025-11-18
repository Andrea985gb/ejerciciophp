<?php
    // Variables Fijas para la simulación
    $saldo_inicial = 1000.00; 
    $pin_correcto = 1234;
    $contrasena_correcta = 5678;

    // Obtener datos
    $pin = intval($_POST['pin'] ?? 0);
    $contrasena = intval($_POST['contrasena'] ?? 0);
    $operacion = $_POST['operacion'] ?? '';
    $monto = floatval($_POST['monto'] ?? 0);

    $mensaje_resultado = "";
    $saldo_actual = $saldo_inicial;
    $result_class = 'a-error';

    // 1. Verificar credenciales
    if ($pin !== $pin_correcto || $contrasena !== $contrasena_correcta) {
        $mensaje_resultado = "❌ Acceso Denegado. PIN o Contraseña incorrectos.";
    } else {
        // 2. Controlar operaciones con condicionales
        switch ($operacion) {
            case '1': // Consultar saldo
                $mensaje_resultado = "✅ Operación Exitosa. Su saldo actual es: **$". number_format($saldo_actual, 2) ."**";
                $result_class = 'a-success';
                break;

            case '2': // Depositar dinero
                if ($monto > 0) {
                    $saldo_actual += $monto;
                    $mensaje_resultado = "✅ Depósito exitoso de $". number_format($monto, 2) .". Su nuevo saldo es: **$". number_format($saldo_actual, 2) ."**";
                    $result_class = 'a-success';
                } else {
                    $mensaje_resultado = "❌ Monto Inválido. El monto a depositar debe ser mayor a cero.";
                }
                break;

            case '3': // Retirar dinero
                if ($monto > 0) {
                    if ($monto <= $saldo_actual) { // Solo si hay saldo suficiente
                        $saldo_actual -= $monto;
                        $mensaje_resultado = "✅ Retiro exitoso de $". number_format($monto, 2) .". Su nuevo saldo es: **$". number_format($saldo_actual, 2) ."**";
                        $result_class = 'a-success';
                    } else {
                        $mensaje_resultado = "❌ Saldo Insuficiente. Su saldo actual es $". number_format($saldo_actual, 2) .".";
                    }
                } else {
                    $mensaje_resultado = "❌ Monto Inválido. El monto a retirar debe ser mayor a cero.";
                }
                break;
            default:
                $mensaje_resultado = "❌ Operación no válida.";
                break;
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del Cajero</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container a-container">
        <h2>🏧 Transacción del Cajero</h2>
        <div class="a-result <?php echo $result_class; ?>">
            <?php echo nl2br($mensaje_resultado); ?>
        </div>
        <?php if ($result_class === 'a-success'): ?>
            <hr>
            <p><strong>Saldo Final (Simulado):</strong> $<?php echo number_format($saldo_actual, 2); ?></p>
        <?php endif; ?>
    </div>
</body>
</html>