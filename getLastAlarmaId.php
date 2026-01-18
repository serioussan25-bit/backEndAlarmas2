<?php
require_once "conexion.php";

$response = array();

try {
    if (!isset($_POST["id_paciente"])) {
        echo json_encode(["success" => false, "error" => "Falta id_paciente"]);
        exit;
    }

    $idPaciente = intval($_POST["id_paciente"]);
    $conn = getConnection();

    $sql = "SELECT id FROM alarma WHERE id_paciente = ? ORDER BY id DESC LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idPaciente);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $response["success"] = true;
        $response["id"] = $row["id"];
    } else {
        $response["success"] = true;
        $response["id"] = 0; // no hay alarmas
    }

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);
?>