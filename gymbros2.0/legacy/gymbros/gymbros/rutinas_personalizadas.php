<?php
include("conexion.php");
session_start();

// Verificar si el coach está logueado
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'coach') {
    header("Location: index.php");
    exit();
}

$id_coach = $_SESSION['id_usuario'];
$nombre_coach = $_SESSION['usuario'];

// Obtener ID del usuario seleccionado
if (!isset($_GET['id'])) {
    header("Location: usuarios_pagados.php");
    exit();
}

$id_usuario = intval($_GET['id']);

// Obtener datos del usuario
$sql_user = "SELECT nombres, apellidos, correo FROM usuarios WHERE id_usuario = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $id_usuario);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows == 0) {
    die("Usuario no encontrado.");
}

$usuario = $result_user->fetch_assoc();

// Mensaje
$mensaje = "";

// Guardar rutina en la nueva tabla
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $descripcion = trim($_POST['descripcion']);

    if (!empty($descripcion)) {
        $sql = "INSERT INTO rutinas_usuario (id_usuario, descripcion) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $id_usuario, $descripcion);

        if ($stmt->execute()) {
            $mensaje = "✅ Rutina guardada correctamente para el usuario.";
        } else {
            $mensaje = "❌ Error al guardar la rutina.";
        }
    } else {
        $mensaje = "⚠️ Debes escribir una descripción.";
    }
}

// Obtener rutinas previas del usuario
$sql_rutinas = "SELECT descripcion, fecha_asignacion FROM rutinas_usuario 
                WHERE id_usuario = ? ORDER BY fecha_asignacion DESC";
$stmt_rutinas = $conn->prepare($sql_rutinas);
$stmt_rutinas->bind_param("i", $id_usuario);
$stmt_rutinas->execute();
$result_rutinas = $stmt_rutinas->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Rutina | GymBros</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --accent: #00aaff;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #0f0f0f;
            color: #fff;
            margin: 0;
            text-align: center;
        }
        h2 {
            color: var(--accent);
            margin-top: 40px;
            font-size: 28px;
        }
        .contenedor {
            max-width: 700px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 15px;
        }
        textarea {
            width: 95%;
            height: 200px;
            border-radius: 10px;
            border: none;
            padding: 15px;
            font-size: 16px;
            background: rgba(255,255,255,0.1);
            color: #fff;
            resize: none;
        }
        textarea::placeholder {
            color: #ccc;
        }
        .btn-guardar {
            margin-top: 20px;
            background: var(--accent);
            border: none;
            color: #000;
            font-weight: 700;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-guardar:hover {
            background: #0088cc;
        }
        .mensaje {
            margin-top: 20px;
            font-weight: 600;
        }
        .rutinas-guardadas {
            margin-top: 40px;
            text-align: left;
        }
        .rutina {
            background: rgba(255,255,255,0.07);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        .rutina small {
            color: #ccc;
        }
        a.volver {
            display: inline-block;
            margin-top: 25px;
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }
        a.volver:hover {
            text-decoration: underline;
        }
        footer {
            padding: 20px 48px;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.05);
            color: #999;
            font-size: 12px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<h2>Asignar Rutina</h2>
<p>Asignando rutina a:  
   <strong><?php echo $usuario['nombres'] . " " . $usuario['apellidos']; ?></strong><br>
   <small><?php echo $usuario['correo']; ?></small>
</p>

<div class="contenedor">
    <form method="POST">
        <label for="descripcion">Descripción de la rutina:</label><br><br>
        <textarea name="descripcion" placeholder="Escribe la rutina personalizada..."></textarea><br>
        <button type="submit" class="btn-guardar">💾 Guardar Rutina</button>
    </form>

    <?php if ($mensaje): ?>
        <div class="mensaje"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <?php if ($result_rutinas->num_rows > 0): ?>
        <div class="rutinas-guardadas">
            <h3>📋 Rutinas previas para este usuario</h3>
            <?php while ($row = $result_rutinas->fetch_assoc()): ?>
                <div class="rutina">
                    <p><?php echo nl2br(htmlspecialchars($row['descripcion'])); ?></p>
                    <small>📅 <?php echo date("d/m/Y H:i", strtotime($row['fecha_asignacion'])); ?></small>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p style="margin-top:30px; color:#aaa;">Aún no se han asignado rutinas.</p>
    <?php endif; ?>

    <a href="usuarios_pagados.php" class="volver">← Volver a usuarios</a>
</div>

<footer>
    <p>© 2025 GymBros. Todos los derechos reservados.</p>
</footer>

</body>
</html>
