<?php
require_once "conexion.php";

header("Content-Type: application/json");

$response = [];

try {
    $conn = getConnection();

    // -------- VALIDAR --------
    if (!isset($_POST["id"], $_POST["id_paciente"], $_POST["updated_at"])) {
        throw new Exception("Faltan parámetros");
    }

    $id          = intval($_POST["id"]);
    $id_paciente = intval($_POST["id_paciente"]);
    $updated_at  = $_POST["updated_at"];

    // -------- OBTENER IMAGEN --------
    $stmt = $conn->prepare(
        "SELECT imagen FROM alarma WHERE id = :id AND id_paciente = :id_paciente"
    );

    $stmt->execute([
        ":id"          => $id,
        ":id_paciente" => $id_paciente
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        throw new Exception("Alarma no encontrada");
    }

    $imagen = $row["imagen"];

    // -------- BORRAR IMAGEN (SI EXISTE) --------
    if ($imagen) {
        $ruta = __DIR__ . "/" . $imagen;
        if (file_exists($ruta)) {
            unlink($ruta);
        }
    }

    // -------- BAJA LÓGICA --------
    $stmt = $conn->prepare(
        "UPDATE alarma 
         SET baja_logica = 1, updated_at = :updated_at 
         WHERE id = :id AND id_paciente = :id_paciente"
    );

    $stmt->execute([
        ":updated_at"  => $updated_at,
        ":id"          => $id,
        ":id_paciente" => $id_paciente
    ]);

    $response["success"] = true;

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);