<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . "/conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$token = $_POST["token"] ?? "";

if (
    !isset($_SESSION["token"]) ||
    !is_string($_SESSION["token"]) ||
    !hash_equals($_SESSION["token"], $token)
) {
    http_response_code(403);
    exit("Solicitud no válida. Regresa a la página principal.");
}

$emocionesPermitidas = [
    "Feliz",
    "Tranquilo/a",
    "Triste",
    "Estresado/a",
    "Preocupado/a",
    "Enojado/a",
];

$emocion = $_POST["emocion"] ?? "";
$intensidad = filter_var(
    $_POST["intensidad"] ?? null,
    FILTER_VALIDATE_INT
);

if (!in_array($emocion, $emocionesPermitidas, true)) {
    exit("Selecciona una emoción válida.");
}

if ($intensidad === false || $intensidad < 1 || $intensidad > 5) {
    exit("La intensidad debe estar entre 1 y 5.");
}

$exito = false;
$errorMensaje = "";

try {
    // Nota: Revisa si tu tabla se llama 'emociones' o 'registros' en tu base de datos
    $sql = "INSERT INTO emociones (emocion, intensidad) VALUES (:emocion, :intensidad)";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        ":emocion" => $emocion,
        ":intensidad" => $intensidad,
    ]);
    
    $exito = true;
} catch (PDOException $error) {
    error_log($error->getMessage());
    $errorMensaje = "No se pudo guardar el registro. Inténtalo nuevamente.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Guardado - Mente Sana</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div style="text-align: center; margin-top: 80px;">
        <?php if ($exito): ?>
            <h2>¡Tu registro se guardó con éxito!</h2>
            <p>Gracias por tomarte un momento para reconocer cómo te sientes.</p>
        <?php else: ?>
            <h2>Hubo un error al guardar</h2>
            <p><?php echo htmlspecialchars($errorMensaje, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        
        <br>
        <a href="index.php"><button>Volver al inicio</button></a>
    </div>
</body>
</html>
