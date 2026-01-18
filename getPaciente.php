<?php
require_once "conexion.php";

header("Content-Type: application/json");

$response = [];

try {
    if (!isset($_GET["id"])) {
        throw new Exception("Falta parámetro id");
    }

    $id = intval($_GET["id"]);

    $conn = getConnection();

    $stmt = $conn->prepare(
        "SELECT id, nombre FROM paciente WHERE id = :id"
    );

    $stmt->execute([
        ":id" => $id
    ]);

    $paciente = $stmt->fetch();

    if ($paciente) {
        $response["success"] = true;
        $response["paciente"] = $paciente;
    } else {
        $response["success"] = false;
        $response["error"] = "No existe paciente con ID $id";
    }

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);