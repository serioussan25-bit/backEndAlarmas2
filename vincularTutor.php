<?php
require_once "conexion.php";
header("Content-Type: application/json");

$response = [
    "success" => false
];

try {
    $conn = getConnection();

    // ---------- VALIDAR ----------
    if (!isset($_POST["id_tutor"], $_POST["id_paciente"])) {
        throw new Exception("Faltan parámetros obligatorios");
    }

    $idTutor    = (int) $_POST["id_tutor"];
    $idPaciente = (int) $_POST["id_paciente"];

    // ---------- VERIFICAR PACIENTE ----------
    $stmt = $conn->prepare(
        "SELECT id FROM paciente WHERE id = :id"
    );
    $stmt->execute([
        ":id" => $idPaciente
    ]);

    if (!$stmt->fetch()) {
        throw new Exception("El paciente no existe en la base de datos");
    }

    // ---------- UPDATE TUTOR ----------
    $stmt = $conn->prepare(
        "UPDATE tutor SET id_paciente = :id_paciente WHERE id = :id_tutor"
    );
    $stmt->execute([
        ":id_paciente" => $idPaciente,
        ":id_tutor"    => $idTutor
    ]);

    if ($stmt->rowCount() === 0) {
        throw new Exception("No se pudo actualizar el tutor");
    }

    $response["success"] = true;
    $response["message"] = "Tutor vinculado correctamente al paciente";

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);