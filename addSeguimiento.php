<?php
require_once "conexion.php";

header("Content-Type: application/json");

$response = [];

try {
    $conn = getConnection();

    // -------- VALIDAR DATOS --------
    $required = ["atendida", "id_alarma", "id_paciente", "fecha_hora"];

    foreach ($required as $key) {
        if (!isset($_POST[$key])) {
            throw new Exception("Falta parámetro: $key");
        }
    }

    // -------- CAPTURAR DATOS --------
    $atendida   = (int) $_POST["atendida"];
    $idAlarma   = (int) $_POST["id_alarma"];
    $idPaciente = (int) $_POST["id_paciente"];
    $fechaHora  = $_POST["fecha_hora"];

    // -------- INSERT (PDO) --------
    $sql = "
        INSERT INTO seguimiento (
            atendida, id_alarma, id_paciente, fecha_hora
        ) VALUES (
            :atendida, :id_alarma, :id_paciente, :fecha_hora
        )
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":atendida"   => $atendida,
        ":id_alarma"  => $idAlarma,
        ":id_paciente"=> $idPaciente,
        ":fecha_hora" => $fechaHora
    ]);

    $response["success"] = true;
    $response["id"] = $conn->lastInsertId();
    $response["updated_at"] = round(microtime(true) * 1000);

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);