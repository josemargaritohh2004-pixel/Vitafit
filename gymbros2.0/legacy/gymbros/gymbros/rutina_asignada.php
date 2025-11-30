<?php
session_start();
include("conexion.php");

// Verificar login del usuario
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Consultar la última rutina personalizada asignada al usuario
$sql = "SELECT descripcion, fecha_asignacion 
        FROM rutinas_usuario 
        WHERE id_usuario = ?
        ORDER BY fecha_asignacion DESC
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

$descripcion = "";

if ($fila = $resultado->fetch_assoc()) {
    $descripcion = $fila['descripcion'];
} else {
    $descripcion = "No tienes una rutina personalizada asignada aún.";
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Rutina | Vitafit</title>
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

        footer {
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
    <div><a href="index_usuario.php">← Volver</a></div>
</header>

<div class="content">
    <h1>Mi Rutina Personalizada</h1>

    <div class="descripcion">
        <?php echo nl2br(htmlspecialchars($descripcion)); ?>
    </div>

    <a href="index.php" class="btn-volver">Volver</a>
</div>

<footer>
    <p>© 2025 Vitafit. Todos los derechos reservados.</p>
</footer>

</body>
</html>
