<?php
require_once "conexion.php";

header("Content-Type: application/json; charset=UTF-8");

$response = [];

try {
    if (!isset($_POST["id_paciente"])) {
        throw new Exception("Falta id_paciente");
    }

    $idPaciente = intval($_POST["id_paciente"]);

    $conn = getConnection();

    $stmt = $conn->prepare(
        "SELECT *
         FROM nota
         WHERE baja_logica = 0
           AND id_paciente = :id"
    );

    $stmt->execute([
        ":id" => $idPaciente
    ]);

    $notas = $stmt->fetchAll();

    $response["success"] = true;
    $response["notas"] = $notas;

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);