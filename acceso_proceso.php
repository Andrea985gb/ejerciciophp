<?php
    // Credenciales correctas simuladas
    $usuario_correcto = "admin";
    $contrasena_correcto = "12345";

    // Obtener los datos del formulario
    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    $mensaje_acceso = "";
    $result_class = "";

    // Lógica de verificación con condicionales
    if ($usuario === $usuario_correcto && $contrasena === $contrasena_correcto) {
        $mensaje_acceso = "✅ Acceso concedido"; // Si ambos son correctos
        $result_class = "s-granted";
    } elseif ($usuario === $usuario_correcto && $contrasena !== $contrasena_correcto) {
        $mensaje_acceso = "⚠️ Contraseña incorrecta"; // Si solo el usuario es correcto
        $result_class = "s-wrong-pass";
    } else {
        $mensaje_acceso = "❌ Usuario no registrado"; // Si el usuario no existe
        $result_class = "s-not-found";
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Acceso</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container s-container">
        <h2>🔒 Verificación de Acceso</h2>
        <p><strong>Usuario Ingresado:</strong> <?php echo htmlspecialchars($usuario); ?></p>
        <hr>
        <div class="s-result <?php echo $result_class; ?>">
            <?php echo $mensaje_acceso; ?>
        </div>
    </div>
</body>
</html>