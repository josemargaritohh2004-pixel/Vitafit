<?php
// ¡NO DEBE HABER NADA ARRIBA DE ESTA ETIQUETA!

// =================================================================
// 1. CONEXIÓN Y LIMPIEZA DE BÚFER
// =================================================================
$servername = "localhost";
$username = "root";       
$password = "";           
$database = "gymbros";    

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    goto fallback;
}

// **SOLUCIÓN CRÍTICA:** Limpia cualquier dato que haya podido imprimirse antes.
ob_clean(); 


// =================================================================
// 2. LÓGICA PARA MOSTRAR IMAGEN DESDE LONGBLOB
// =================================================================

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_producto = (int)$_GET['id'];

    // Selecciona el BLOB de la imagen y el tipo MIME
    $sql = "SELECT imagen_tipo, imagen FROM productos WHERE id_producto = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        
        $stmt->store_result();
        // $datos_imagen contendrá el BLOB guardado en la columna 'imagen'
        $stmt->bind_result($tipo, $datos_imagen); 
        $stmt->fetch();
        $stmt->close();
        $conn->close(); 

        $tipo = trim((string)$tipo); 
        
        if ($datos_imagen && !empty($tipo)) {
            // Envía la cabecera y el contenido binario (la imagen)
            header("Content-Type: " . $tipo);
            header("Content-Length: " . strlen($datos_imagen)); 
            echo $datos_imagen;
            exit; 
        }
    }
}

// =================================================================
// 3. FALLBACK
// =================================================================
fallback:
header("Content-Type: image/svg+xml");
echo '<svg width="40" height="40" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><rect width="40" height="40" fill="#1a1b1c"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-family="Arial" font-size="10" fill="#a0a0a0">N/A</text></svg>';
exit;
?>