<?php
// ⚠️ IMPORTANTE: No debe haber espacios ni texto antes de esta línea

// ======================================================================
// 1. CONEXIÓN A LA BASE DE DATOS
// ======================================================================
$servername = "localhost";
$username = "root";
$password = "";
$database = "gymbros"; // o "vitafit" si ya lo cambiaste

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    fallback();
}

// ======================================================================
// 2. LIMPIAR CUALQUIER SALIDA ANTES DE ENVIAR LA IMAGEN
// ======================================================================
if (ob_get_level()) {
    ob_end_clean();
}

// ======================================================================
// 3. OBTENER IMAGEN POR ID
// ======================================================================
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_producto = (int)$_GET['id'];

    $sql = "SELECT imagen, imagen_tipo FROM productos WHERE id_producto = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($imagen, $tipo);
            $stmt->fetch();

            if (!empty($imagen) && !empty($tipo)) {
                header("Content-Type: $tipo");
                echo $imagen;
                $stmt->close();
                $conn->close();
                exit;
            }
        }

        $stmt->close();
    }
}

$conn->close();
fallback();


// ======================================================================
// 4. FUNCIÓN FALLBACK: MUESTRA UNA IMAGEN POR DEFECTO SI NO EXISTE
// ======================================================================
function fallback() {
    header("Content-Type: image/svg+xml");
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120">
            <rect width="100%" height="100%" fill="#2e2e2e"/>
            <text x="50%" y="50%" fill="#ccc" font-size="14" font-family="Arial" dominant-baseline="middle" text-anchor="middle">
                Sin imagen
            </text>
          </svg>';
    exit;
}
?>
