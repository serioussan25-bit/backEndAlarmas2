<?php
require_once "conexion.php";
$response = array();

try {
    $conn = getConnection();

    $id = $_GET["id"];
    $idPaciente = $_GET["id_paciente"];

    $sql = "SELECT * FROM alarma WHERE id = ? AND id_paciente = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $idPaciente);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $response["success"] = true;
        $response["alarma"] = $row;
    } else {
        $response["success"] = false;
        $response["error"] = "No encontrada";
    }

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);
?>