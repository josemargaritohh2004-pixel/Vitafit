<?php
header("Content-Type: application/json; charset=utf-8");
session_start();

// SI NO ESTÁ LOGUEADO
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(["mensaje" => "No has iniciado sesión"]);
    exit;
}

// Conexión a tu base de datos
$conexion = new mysqli("localhost", "root", "", "gymbros");

if ($conexion->connect_error) {
    echo json_encode(["mensaje" => "Error en la conexión"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$plan = $data["plan"];
$precio = $data["precio"];

$id_usuario = $_SESSION["id_usuario"];

// Guardar valor de plan según precio
if ($precio == "100") {
    $plan_nombre = "1 mes";
} elseif ($precio == "500") {
    $plan_nombre = "6 meses";
} elseif ($precio == "1000") {
    $plan_nombre = "1 año";
} else {
    $plan_nombre = "Desconocido";
}

$sql = "UPDATE usuarios 
        SET pago = 1, plan = ?
        WHERE id_usuario = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("si", $plan_nombre, $id_usuario);

if ($stmt->execute()) {
    echo json_encode(["mensaje" => "Pago registrado correctamente."]);
} else {
    echo json_encode(["mensaje" => "Error al guardar."]);
}

$stmt->close();
$conexion->close();
?>
