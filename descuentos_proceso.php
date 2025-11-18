<?php
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $documento = htmlspecialchars($_POST['documento'] ?? '');
    $monto_compra = floatval($_POST['monto'] ?? 0);
    $membresia = htmlspecialchars($_POST['membresia'] ?? 'Normal');

    $descuento_porcentaje = 0;

    if ($membresia === 'Oro') {
        $descuento_porcentaje = 0.20; 
    } elseif ($membresia === 'Plata') {
        $descuento_porcentaje = 0.10; 
    }

    $monto_descuento = $monto_compra * $descuento_porcentaje;
    $total_a_pagar = $monto_compra - $monto_descuento;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Descuento</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container m-container">
        <h2>🛍️ Detalle de la Compra</h2>
        <p><strong>Cliente:</strong> <?php echo $nombre; ?></p>
        <p><strong>Documento:</strong> <?php echo $documento; ?></p>
        <p><strong>Tipo de Membresía:</strong> <?php echo $membresia; ?></p>
        <p><strong>Monto Original:</strong> $<?php echo number_format($monto_compra, 2); ?></p>
        <p><strong>Descuento Aplicado:</strong> <?php echo number_format($descuento_porcentaje * 100, 0); ?>%</p>
        <hr>
        <div class="m-result">
            <p><strong>Monto Ahorrado:</strong> $<?php echo number_format($monto_descuento, 2); ?></p>
            <p><strong>Total Final a Pagar:</strong> <span class="m-final-price">$<?php echo number_format($total_a_pagar, 2); ?></span></p>
        </div>
    </div>
</body>
</html>