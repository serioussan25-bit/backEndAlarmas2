<?php
require_once "conexion.php";

header("Content-Type: application/json");

$response = [];

try {
    $conn = getConnection();

    if (!isset($_POST["id_tutor"])) {
        throw new Exception("Falta el id_tutor");
    }

    $idTutor = intval($_POST["id_tutor"]);

    // -------- DESVINCULAR --------
    $stmt = $conn->prepare(
        "UPDATE tutor SET id_paciente = NULL WHERE id = :id"
    );

    $stmt->execute([
        ":id" => $idTutor
    ]);

    $response["success"] = true;

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);