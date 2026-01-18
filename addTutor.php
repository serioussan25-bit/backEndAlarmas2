<?php
require_once "conexion.php";

header("Content-Type: application/json");

$response = [];

try {
    $conn = getConnection();

    // -------- VALIDAR DATOS --------
    $required = ["nombre_usuario", "email", "password"];

    foreach ($required as $key) {
        if (!isset($_POST[$key]) || $_POST[$key] === "") {
            throw new Exception("Falta parámetro: $key");
        }
    }

    // -------- CAPTURAR DATOS --------
    $username = trim($_POST["nombre_usuario"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    // -------- HASH PASSWORD --------
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

    // -------- INSERT (PDO) --------
    $sql = "
        INSERT INTO tutor (
            nombre_usuario, email, password
        ) VALUES (
            :usuario, :email, :password
        )
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":usuario"  => $username,
        ":email"    => $email,
        ":password" => $passwordHash
    ]);

    $response["success"] = true;
    $response["id"] = $conn->lastInsertId();
    $response["updated_at"] = round(microtime(true) * 1000);

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);