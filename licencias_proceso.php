<?php
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $edad = intval($_POST['edad'] ?? 0);

    $tipo_permiso = "";

    if ($edad < 16) {
        $tipo_permiso = "No pueden conducir"; 
    } elseif ($edad >= 16 && $edad <= 17) {
        $tipo_permiso = "Pueden conducir con Permiso Especial"; 
    } else { // $edad >= 18
        $tipo_permiso = "Licencia Completa"; 
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Licencia</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container l-container">
        <h2>🛣️ Resultado de Permiso de Conducir</h2>
        <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
        <p><strong>Edad:</strong> <?php echo $edad; ?> años</p>
        <hr>
        <div class="l-result">
            <p><strong>Tipo de Permiso:</strong> <span class="l-permission"><?php echo $tipo_permiso; ?></span></p>
        </div>
    </div>
</body>
</html>