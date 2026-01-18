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
         FROM alarma
         WHERE id_paciente = :id
           AND baja_logica = 0"
    );

    $stmt->execute([
        ":id" => $idPaciente
    ]);

    $alarmas = $stmt->fetchAll();

    $response["success"] = true;
    $response["alarmas"] = $alarmas;

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);