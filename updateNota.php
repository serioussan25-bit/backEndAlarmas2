<?php
require_once "conexion.php";
header("Content-Type: application/json");

$response = [
    "success" => false
];

try {
    $conn = getConnection();

    // ---------- VALIDAR ----------
    if (!isset($_POST["id"], $_POST["id_paciente"])) {
        throw new Exception("Faltan parámetros obligatorios");
    }

    $id         = (int) $_POST["id"];
    $idPaciente = (int) $_POST["id_paciente"];

    $titulo       = $_POST["titulo"] ?? null;
    $descripcion  = $_POST["descripcion"] ?? null;
    $bajaLogica   = (int) ($_POST["baja_logica"] ?? 0);
    $updatedAt    = $_POST["updated_at"] ?? null;

    $imagenPost = $_POST["imagen"] ?? null;
    $imagenPath = null;

    // ---------- OBTENER IMAGEN ACTUAL ----------
    $stmt = $conn->prepare(
        "SELECT imagen FROM nota WHERE id = :id AND id_paciente = :id_paciente"
    );
    $stmt->execute([
        ":id" => $id,
        ":id_paciente" => $idPaciente
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        throw new Exception("Nota no encontrada");
    }

    $imagenAnterior = $row["imagen"];

    // ---------- PROCESAR IMAGEN ----------
    if ($imagenPost === null) {
        // mantener
        $imagenPath = $imagenAnterior;

    } elseif ($imagenPost === "") {
        // borrar
        if ($imagenAnterior) {
            $ruta = __DIR__ . "/" . $imagenAnterior;
            if (file_exists($ruta)) {
                unlink($ruta);
            }
        }
        $imagenPath = null;

    } elseif (str_starts_with($imagenPost, "imagenes/")) {
        // ya es URL
        $imagenPath = $imagenPost;

    } else {
        // Base64
        $bin = base64_decode($imagenPost, true);
        if ($bin === false) {
            throw new Exception("Imagen Base64 inválida");
        }

        if ($imagenAnterior) {
            $rutaVieja = __DIR__ . "/" . $imagenAnterior;
            if (file_exists($rutaVieja)) {
                unlink($rutaVieja);
            }
        }

        $dir = __DIR__ . "/imagenes";
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $nombre = "nota_" . time() . "_" . random_int(1000, 9999) . ".jpg";
        file_put_contents("$dir/$nombre", $bin);

        $imagenPath = "imagenes/$nombre";
    }

    // ---------- UPDATE ----------
    $sql = "
        UPDATE nota SET
            titulo = :titulo,
            descripcion = :descripcion,
            imagen = :imagen,
            baja_logica = :baja_logica,
            updated_at = :updated_at
        WHERE id = :id AND id_paciente = :id_paciente
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":titulo"       => $titulo,
        ":descripcion"  => $descripcion,
        ":imagen"       => $imagenPath,
        ":baja_logica"  => $bajaLogica,
        ":updated_at"   => $updatedAt,
        ":id"           => $id,
        ":id_paciente"  => $idPaciente
    ]);

    $response["success"] = true;
    $response["message"] = "Nota actualizada correctamente";

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);