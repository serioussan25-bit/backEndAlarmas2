<?php
require_once "conexion.php";

header("Content-Type: application/json; charset=UTF-8");

$response = [];

try {
    if (!isset($_POST["nombre_usuario"], $_POST["password"])) {
        throw new Exception("Faltan parámetros");
    }

    $username = $_POST["nombre_usuario"];
    $password = $_POST["password"];

    $conn = getConnection();

    $stmt = $conn->prepare(
        "SELECT id, nombre_usuario, email, id_paciente
         FROM tutor
         WHERE nombre_usuario = :user
           AND password = :pass"
    );

    $stmt->execute([
        ":user" => $username,
        ":pass" => $password
    ]);

    $row = $stmt->fetch();

    if ($row) {
        $response["success"] = true;
        $response["id"] = (int) $row["id"];
        $response["nombre_usuario"] = $row["nombre_usuario"];
        $response["email"] = $row["email"];
        $response["id_paciente"] = $row["id_paciente"] !== null
            ? (int) $row["id_paciente"]
            : 0;
    } else {
        $response["success"] = false;
        $response["error"] = "Usuario o contraseña incorrectos";
    }

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);