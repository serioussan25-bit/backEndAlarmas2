<?php
require_once "conexion.php";

header("Content-Type: application/json");

$response = [];

try {
    $conn = getConnection();

    // --------- VALIDAR DATOS ---------
    $required = [
        "id_paciente","titulo","tono","estado",
        "domingo","lunes","martes","miercoles","jueves","viernes","sabado",
        "hora","minuto","updated_at"
    ];

    foreach ($required as $key) {
        if (!isset($_POST[$key])) {
            throw new Exception("Falta parámetro: $key");
        }
    }

    // --------- CAPTURAR DATOS ---------
    $idPaciente  = (int) $_POST["id_paciente"];
    $titulo      = $_POST["titulo"];
    $descripcion = $_POST["descripcion"] ?? null;
    $tono        = $_POST["tono"];

    $imagenBase64 = $_POST["imagen"] ?? null;
    $imagenPath  = null;

    $estado     = (int) $_POST["estado"];
    $domingo    = (int) $_POST["domingo"];
    $lunes      = (int) $_POST["lunes"];
    $martes     = (int) $_POST["martes"];
    $miercoles  = (int) $_POST["miercoles"];
    $jueves     = (int) $_POST["jueves"];
    $viernes    = (int) $_POST["viernes"];
    $sabado     = (int) $_POST["sabado"];

    $bajaLogica = 0;
    $hora       = (int) $_POST["hora"];
    $minuto     = (int) $_POST["minuto"];
    $updated_at = $_POST["updated_at"];

    // --------- GUARDAR IMAGEN (SI VIENE) ---------
    if (!empty($imagenBase64)) {

        $imagenBinaria = base64_decode($imagenBase64, true);

        if ($imagenBinaria === false) {
            throw new Exception("Imagen Base64 inválida");
        }

        $dir = __DIR__ . "/imagenes";
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $nombre = "alarma_" . time() . "_" . rand(1000,9999) . ".jpg";
        $rutaFisica = $dir . "/" . $nombre;
        $imagenPath = "imagenes/" . $nombre;

        file_put_contents($rutaFisica, $imagenBinaria);
    }

    // --------- INSERT (PDO) ---------
    $sql = "
        INSERT INTO alarma (
            id_paciente, titulo, descripcion, tono, imagen, estado,
            domingo, lunes, martes, miercoles, jueves, viernes, sabado,
            baja_logica, hora, minuto, updated_at
        ) VALUES (
            :id_paciente, :titulo, :descripcion, :tono, :imagen, :estado,
            :domingo, :lunes, :martes, :miercoles, :jueves, :viernes, :sabado,
            :baja_logica, :hora, :minuto, :updated_at
        )
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":id_paciente" => $idPaciente,
        ":titulo"      => $titulo,
        ":descripcion" => $descripcion,
        ":tono"        => $tono,
        ":imagen"      => $imagenPath,
        ":estado"      => $estado,
        ":domingo"     => $domingo,
        ":lunes"       => $lunes,
        ":martes"      => $martes,
        ":miercoles"   => $miercoles,
        ":jueves"      => $jueves,
        ":viernes"     => $viernes,
        ":sabado"      => $sabado,
        ":baja_logica" => $bajaLogica,
        ":hora"        => $hora,
        ":minuto"      => $minuto,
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