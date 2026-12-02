<?php
declare(strict_types=1);

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "salud_mental.sql";

try {
    $conexion = new PDO(
        "mysql:host={$servidor};dbname={$base_datos};charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    exit("No se pudo conectar con la base de datos. Verifica que MySQL esté activo y que los datos sean correctos.");
}