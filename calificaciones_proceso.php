<?php
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $grado = htmlspecialchars($_POST['grado'] ?? '');
    $materia = htmlspecialchars($_POST['materia'] ?? '');
    $nota_numerica = intval($_POST['nota'] ?? 0);

    $nota_letra = "";

    // Lógica de conversión (0-100) a letra
    if ($nota_numerica >= 90) {
        $nota_letra = "A"; // A (90-100)
    } elseif ($nota_numerica >= 80) {
        $nota_letra = "B"; // B (80-89)
    } elseif ($nota_numerica >= 70) {
        $nota_letra = "C"; // C (70-79)
    } elseif ($nota_numerica >= 60) {
        $nota_letra = "D"; // D (60-69)
    } else {
        $nota_letra = "F"; // F (<60)
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Calificación</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container c-container">
        <h2>🔠 Resultado de Calificación</h2>
        <p><strong>Alumno:</strong> <?php echo $nombre; ?></p>
        <p><strong>Grado:</strong> <?php echo $grado; ?></p>
        <p><strong>Materia:</strong> <?php echo $materia; ?></p>
        <p><strong>Nota Numérica:</strong> <?php echo $nota_numerica; ?></p>
        <hr>
        <div class="c-result">
            <p><strong>Calificación con Letra:</strong> <span class="c-letter"><?php echo $nota_letra; ?></span></p>
        </div>
    </div>
</body>
</html>