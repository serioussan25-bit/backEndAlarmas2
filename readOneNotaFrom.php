<?php
require_once "conexion.php";

$response = array();

try {
    $conn = getConnection();
    $id = $_POST["id"];
    $id_paciente = $_POST["id_paciente"];

    $sql = "SELECT * FROM nota WHERE id=? AND id_paciente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $id_paciente);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $response["success"] = true;
        $response["data"] = $row;
    } else {
        $response["success"] = false;
        $response["error"] = "No encontrado";
    }

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);
?>