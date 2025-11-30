<?php
include("conexion.php");
session_start();

// Verificar si el usuario es coach
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'coach') {
    header("Location: index.php");
    exit();
}

$id_coach = $_SESSION['id_usuario'];
$nombre_coach = $_SESSION['usuario'];

// Obtener clase desde la URL
$clase = isset($_GET['clase']) ? strtolower($_GET['clase']) : 'fuerza';
$mensaje = "";

// Guardar rutina en la base de datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $descripcion = trim($_POST['descripcion']);

    if (!empty($descripcion)) {
        $sql = "INSERT INTO rutinas (clase, descripcion, id_coach) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $clase, $descripcion, $id_coach);

        if ($stmt->execute()) {
            $mensaje = "✅ Rutina para la clase de " . ucfirst($clase) . " guardada correctamente.";
        } else {
            $mensaje = "❌ Error al guardar la rutina.";
        }
    } else {
        $mensaje = "⚠️ Por favor, escribe una descripción para la rutina.";
    }
}

// Obtener rutinas anteriores del coach para esta clase
$sql_rutinas = "SELECT descripcion, fecha_asignacion FROM rutinas WHERE id_coach = ? AND clase = ? ORDER BY fecha_asignacion DESC";
$stmt_rutinas = $conn->prepare($sql_rutinas);
$stmt_rutinas->bind_param("is", $id_coach, $clase);
$stmt_rutinas->execute();
$result_rutinas = $stmt_rutinas->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Rutina - <?php echo ucfirst($clase); ?> | GymBros</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #0e0e0e;
            color: #fff;
            margin: 0;
            text-align: center;
        }
        h2 {
            color: #0088cc;
            margin-top: 40px;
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
            font-family: 'Montserrat', sans-serif;
            resize: none;
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        textarea::placeholder {
            color: #ccc;
        }
        .btn-guardar {
            margin-top: 20px;
            background: #0088cc;
            border: none;
            color: #000;
            font-weight: 700;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-guardar:hover {
            background: #0088cc;
        }
        .mensaje {
            margin-top: 20px;
            font-weight: 600;
        }
        a.volver {
            display: inline-block;
            margin-top: 25px;
            color: #0088cc;
            text-decoration: none;
            font-weight: 600;
        }
        a.volver:hover {
            text-decoration: underline;
        }
        .rutinas-guardadas {
            margin-top: 40px;
            text-align: left;
        }
        .rutina {
            background: rgba(255, 255, 255, 0.07);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        .rutina small {
            color: #ccc;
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

    <h2>Asignar Rutina - <?php echo ucfirst($clase); ?></h2>
    <p>Coach: <strong><?php echo htmlspecialchars($nombre_coach); ?></strong></p>

    <div class="contenedor">
        <form method="POST">
            <label for="descripcion">Descripción de la rutina:</label><br><br>
            <textarea name="descripcion" id="descripcion" placeholder="Escribe aquí la rutina completa para la clase de <?php echo ucfirst($clase); ?>..."></textarea><br>
            <button type="submit" class="btn-guardar">💾 Guardar Rutina</button>
        </form>

        <?php if ($mensaje): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <?php if ($result_rutinas->num_rows > 0): ?>
            <div class="rutinas-guardadas">
                <h3>📋 Rutinas guardadas previamente</h3>
                <?php while ($row = $result_rutinas->fetch_assoc()): ?>
                    <div class="rutina">
                        <p><?php echo nl2br(htmlspecialchars($row['descripcion'])); ?></p>
                        <small>📅 <?php echo date("d/m/Y H:i", strtotime($row['fecha_asignacion'])); ?></small>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="margin-top:30px; color:#aaa;">No hay rutinas guardadas para esta clase.</p>
        <?php endif; ?>

        <a href="coach_rutinas.php" class="volver">← Volver a las clases</a>
    </div>
        
    <footer>
        <p>© 2025 GymBros. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
