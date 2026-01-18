<?php
require_once "conexion.php";

$response = [];

try {
    $conn = getConnection();

    $nombre = $_POST["nombre"] ?? null;

    if (!$nombre) {
        throw new Exception("Falta el nombre");
    }

    $sql = "INSERT INTO paciente (nombre) VALUES (:nombre)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":nombre" => $nombre
    ]);

    $response["success"] = true;
    $response["id"] = $conn->lastInsertId();

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);

?>