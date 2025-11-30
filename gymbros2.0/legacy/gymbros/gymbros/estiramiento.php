<?php
session_start();
include("conexion.php"); // Asegúrate de que este archivo define $conn

// Nombre de la clase actual
$clase_actual = "Estiramiento";

// Consultar la descripción de la clase "Zumba"
$sql = "SELECT descripcion FROM rutinas WHERE clase = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $clase_actual);
$stmt->execute();
$resultado = $stmt->get_result();

// Variable para guardar la descripción
$descripcion = "";

// Si hay resultados, obtener la descripción
if ($fila = $resultado->fetch_assoc()) {
    $descripcion = $fila['descripcion'];
} else {
    $descripcion = "No hay una rutina registrada aún para esta clase.";
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estiramiento | Vitafit</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            margin:0;
            font-family:"Montserrat",sans-serif;
            background:linear-gradient(180deg,#0d0e0f 0%,#111213 100%);
            color:#e9e9e9;
        }
        header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:28px 48px;
            background:#0f1112;
            border-bottom:1px solid rgba(255,255,255,0.05);
        }
        .logo { font-weight:900; font-size:20px; }
        .logo span { color:#ffd800; }
        a { text-decoration:none; color:#ffd800; }
        .content {
            padding:60px 48px;
            max-width:900px;
            margin:auto;
            text-align:center;
        }
        h1 {
            font-size:42px;
            color:#ffd800;
            margin-bottom:10px;
        }
        .descripcion {
            background:#1a1b1c;
            padding:20px;
            border-radius:12px;
            margin-top:20px;
            text-align:left;
            line-height:1.6;
        }
        .btn-volver {
            display:inline-block;
            margin-top:40px;
            padding:10px 20px;
            background:#ffd800;
            color:#111;
            font-weight:700;
            border-radius:8px;
            transition:0.3s;
        }
        .btn-volver:hover {
            background:#ffcc00;
            transform:translateY(-2px);
        }
        
        footer{
            padding:20px 48px;
            text-align:center;
            border-top:1px solid rgba(255,255,255,0.05);
            color:var(--muted);
            font-size:12px;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">Vita<span>fit</span></div>
        <div><a href="clases.php">← Volver a Clases</a></div>
    </header>

    <div class="content">
        <h1>Clase de Estiramiento</h1>
        <div class="descripcion">
            <?php echo nl2br(htmlspecialchars($descripcion)); ?>
        </div>
        <a href="clases.php" class="btn-volver">Volver a Clases</a>
    </div>

    <footer>
        <p>© 2025 Vitafit. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
