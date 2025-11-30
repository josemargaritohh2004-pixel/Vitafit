
<?php
$servername = "localhost";
$username = "root";      // Tu usuario de MySQL
$password = "";          // Tu contraseña (si tienes)
$database = "gymbros";  // Nombre de tu base de datos

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
