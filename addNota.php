<?php
require_once "conexion.php";

header("Content-Type: application/json");

$response = [];

try {
    $conn = getConnection();

    // -------- VALIDAR DATOS --------
    $required = ["titulo", "id_paciente", "baja_logica", "updated_at"];

    foreach ($required as $key) {
        if (!isset($_POST[$key])) {
            throw new Exception("Falta parámetro: $key");
        }
    }

    // -------- CAPTURAR DATOS --------
    $titulo      = $_POST["titulo"];
    $descripcion = $_POST["descripcion"] ?? null;
    $imagenBase64 = $_POST["imagen"] ?? null;
    $imagenPath  = null;

    $idPaciente  = (int) $_POST["id_paciente"];
    $bajaLogica  = (int) $_POST["baja_logica"];
    $updated_at  = $_POST["updated_at"];

    // -------- GUARDAR IMAGEN --------
    if (!empty($imagenBase64)) {

        $imagenBinaria = base64_decode($imagenBase64, true);

        if ($imagenBinaria === false) {
            throw new Exception("Imagen Base64 inválida");
        }

        $dir = __DIR__ . "/imagenes";
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $nombre = "nota_" . time() . "_" . rand(1000,9999) . ".jpg";
        $rutaFisica = $dir . "/" . $nombre;
        $imagenPath = "imagenes/" . $nombre;

        file_put_contents($rutaFisica, $imagenBinaria);
    }

    // -------- INSERT (PDO) --------
    $sql = "
        INSERT INTO nota (
            titulo, descripcion, imagen,
            id_paciente, baja_logica, updated_at
        ) VALUES (
            :titulo, :descripcion, :imagen,
            :id_paciente, :baja_logica, :updated_at
        )
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":titulo"      => $titulo,
        ":descripcion" => $descripcion,
        ":imagen"      => $imagenPath,
        ":id_paciente" => $idPaciente,
        ":baja_logica" => $bajaLogica,
        ":updated_at"  => $updated_at
    ]);

    $response["success"] = true;
    $response["id"] = $conn->lastInsertId();
    $response["updated_at"] = round(microtime(true) * 1000);

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);