<?php


$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$path = rtrim($path, '/');
if ($path === '') $path = '/';

switch ($path) {

    case '/':
        echo "API funcionando";
        break;

    case '/addAlarma.php':
        require __DIR__ . '/addAlarma.php';
        break;

    case '/addNota.php':
        require __DIR__ . '/addNota.php';
        break;
    case '/addPaciente':
        require __DIR__ . '/addPaciente.php';
        break;
    case '/addSeguimiento.php':
        require __DIR__ . '/addSeguimiento.php';
        break;
    case '/addTutor.php':
        require __DIR__ . '/addTutor.php';
        break;
    case '/deleteAlarma.php':
        require __DIR__ . '/deleteAlarma.php';
        break;
    case '/deleteNota.php':
        require __DIR__ . '/deleteNota.php';
        break;
    case '/desvincular.php':
        require __DIR__ . '/desvincular.php';
        break;
    case '/getPaciente.php':
        require __DIR__ . '/getPaciente.php';
        break;
    case '/loginTutor.php':
        require __DIR__ . '/loginTutor.php';
        break;
    case '/readAllAlarmas.php':
        require __DIR__ . '/ReadAllAlarmas.php';
        break;
    case '/readAllAlarmasSync.php':
        require __DIR__ . '/readAllAlarmasSync.php';
        break;
    case '/readAllNotasFrom.php':
        require __DIR__ . '/readAllNotasFrom.php';
        break;
    case '/readAllNotasSync.php':
        require __DIR__ . '/readAllNotasSync.php';
        break;
    case '/readAllSeguimientoFrom.php':
        require __DIR__ . '/readAllSeguimientoFrom.php';
        break;
    case '/readOneAlarmaFrom.php':
        require __DIR__ . '/readOneAlarmaFrom.php';
        break;
    case '/readOneNotaFrom.php':
        require __DIR__ . '/readOneNotaFrom.php';
        break;
    case '/updateAlarma.php':
        require __DIR__ . '/updateAlarma.php';
        break;
    case '/updateNota.php':
        require __DIR__ . '/updateNota.php';
        break;
    case '/vincularTutor.php':
        require __DIR__ . '/vincularTutor.php';
        break;

    default:
        http_response_code(404);
        echo "Endpoint no encontrado";
}
?>