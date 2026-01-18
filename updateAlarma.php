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

    $titulo      = $_POST["titulo"] ?? null;
    $descripcion = $_POST["descripcion"] ?? null;
    $tono        = $_POST["tono"] ?? null;

    $imagenPost = $_POST["imagen"] ?? null;
    $imagenPath = null;

    $estado     = (int) ($_POST["estado"] ?? 0);
    $domingo    = (int) ($_POST["domingo"] ?? 0);
    $lunes      = (int) ($_POST["lunes"] ?? 0);
    $martes     = (int) ($_POST["martes"] ?? 0);
    $miercoles  = (int) ($_POST["miercoles"] ?? 0);
    $jueves     = (int) ($_POST["jueves"] ?? 0);
    $viernes    = (int) ($_POST["viernes"] ?? 0);
    $sabado     = (int) ($_POST["sabado"] ?? 0);
    $bajaLogica = (int) ($_POST["baja_logica"] ?? 0);
    $hora       = (int) ($_POST["hora"] ?? 0);
    $minuto     = (int) ($_POST["minuto"] ?? 0);
    $updated_at = $_POST["updated_at"] ?? null;

    // ---------- OBTENER IMAGEN ACTUAL ----------
    $stmt = $conn->prepare(
        "SELECT imagen FROM alarma WHERE id = :id AND id_paciente = :id_paciente"
    );
    $stmt->execute([
        ":id" => $id,
        ":id_paciente" => $idPaciente
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        throw new Exception("Alarma no encontrada");
    }

    $imagenAnterior = $row["imagen"];

    // ---------- PROCESAR IMAGEN ----------
    if ($imagenPost === null) {
        // no vino nada → mantener
        $imagenPath = $imagenAnterior;

    } elseif ($imagenPost === "") {
        // borrar imagen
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
        // Base64 nueva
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

        $nombre = "alarma_" . time() . "_" . random_int(1000, 9999) . ".jpg";
        file_put_contents("$dir/$nombre", $bin);

        $imagenPath = "imagenes/$nombre";
    }

    // ---------- UPDATE ----------
    $sql = "
        UPDATE alarma SET
            titulo = :titulo,
            descripcion = :descripcion,
            tono = :tono,
            imagen = :imagen,
            estado = :estado,
            domingo = :domingo,
            lunes = :lunes,
            martes = :martes,
            miercoles = :miercoles,
            jueves = :jueves,
            viernes = :viernes,
            sabado = :sabado,
            baja_logica = :baja_logica,
            hora = :hora,
            minuto = :minuto,
            updated_at = :updated_at
        WHERE id = :id AND id_paciente = :id_paciente
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":titulo"       => $titulo,
        ":descripcion"  => $descripcion,
        ":tono"         => $tono,
        ":imagen"       => $imagenPath,
        ":estado"       => $estado,
        ":domingo"      => $domingo,
        ":lunes"        => $lunes,
        ":martes"       => $martes,
        ":miercoles"    => $miercoles,
        ":jueves"       => $jueves,
        ":viernes"      => $viernes,
        ":sabado"       => $sabado,
        ":baja_logica"  => $bajaLogica,
        ":hora"         => $hora,
        ":minuto"       => $minuto,
        ":updated_at"   => $updated_at,
        ":id"           => $id,
        ":id_paciente"  => $idPaciente
    ]);

    $response["success"] = true;
    $response["message"] = "Alarma actualizada correctamente";

} catch (Exception $e) {
    $response["success"] = false;
    $response["error"] = $e->getMessage();
}

echo json_encode($response);