<?php



function getConnection() {


    
    $host = "mysql.railway.internal";
    $user = "root";
    $pass = "pfsbTetPJwdVsFkMUtiMGGHkuftQhqXR";
    $db   = "railway";
    $port = "3306";


    try {
        $conn = new PDO(
            "mysql:host=$host;dbname=$db;port=$port;charset=utf8",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );

        return $conn;

    } catch (PDOException $e) {
        echo json_encode([
            "success" => false,
            "error" => "Error de conexión: " . $e->getMessage()
        ]);
        exit;
    }
}
?>
