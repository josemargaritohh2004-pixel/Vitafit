<?php
session_start();

// Verificar sesión y rol
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'coach') {
    header("Location: index.php");
    exit();
}

$nombre_coach = $_SESSION['usuario'];

// Conexión a la BD
$conexion = new mysqli("localhost", "root", "", "gymbros");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener solo usuarios con pago = 1
$sql = "SELECT id_usuario, nombres, apellidos, correo, plan FROM usuarios WHERE pago = 1";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios Premium | Vitafit Coach</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg:#0f1112;
            --accent:#00aaff;     /* Azul único */
            --text:#e9e9e9;
            --muted:#a0a0a0;
            --card:#1a1b1c;
            --radius:18px;
            --shadow: rgba(0,170,255,0.4);
        }

        *{box-sizing:border-box;}
        body{
            margin:0;
            font-family:"Montserrat",sans-serif;
            background: linear-gradient(180deg,#0d0e0f 0%, #111213 100%);
            color:var(--text);
        }

        header{
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:28px 48px;
            background-color: var(--bg);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .logo{
            font-weight:900;
            font-size:20px;
            color:var(--text);
        }
        .logo span{color:var(--accent);}

        nav ul{
            list-style:none;
            display:flex;
            gap:20px;
            padding:0;
            margin:0;
        }
        nav a{
            text-decoration:none;
            color:#d6d6d6;
            font-weight:600;
            transition:0.3s;
        }
        nav a:hover{
            color:var(--accent);
        }

        .bienvenida{font-size:14px;font-weight:500;}

        .btn-cerrar{
            background:var(--accent);
            color:#fff;
            border-radius:999px;
            padding:10px 18px;
            text-decoration:none;
            font-weight:700;
            transition:0.3s;
        }
        .btn-cerrar:hover{
            background:var(--accent);
            opacity:0.8;
            transform:translateY(-2px);
        }

        .section{
            padding:60px 48px;
        }
        .section h2{
            font-size:36px;
            font-weight:800;
            margin-bottom:20px;
            color:var(--accent);
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:30px;
            background:var(--card);
            border-radius:var(--radius);
            overflow:hidden;
        }
        th, td{
            padding:15px;
            text-align:left;
        }

        th{
            background:var(--accent);
            color:#fff;
            font-weight:700;
        }

        tr:nth-child(even){
            background:rgba(255,255,255,0.03);
        }

        tr:hover{
            background:rgba(0,170,255,0.13);
            transition:0.2s;
        }

        /* 🔵 Botón redondo estilo premium */
        .btn-bottom-right {
            background: #282828;
            color: var(--accent);
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
            text-decoration: none;
            transition: 0.3s;
            margin: auto;
        }

        .btn-bottom-right:hover {
            background: #111;
            color: var(--accent);
        }

        footer{
            padding:20px 48px;
            text-align:center;
            color:var(--muted);
            border-top:1px solid rgba(255,255,255,0.05);
            font-size:12px;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">Vitafit <span>Coach</span></div>

    <nav>
        <ul>
            <li><a href="coach_index.php">Inicio</a></li>
            <li><a href="usuarios_pagados.php" style="color: var(--accent); font-weight:700;">Usuarios Premium</a></li>
        </ul>
    </nav>

    <div class="botones-header">
        <span class="bienvenida">🏋️ Coach: <?php echo htmlspecialchars($nombre_coach); ?></span>
        <a href="logout.php" class="btn-cerrar">Cerrar sesión</a>
    </div>
</header>

<section class="section">
    <h2>Usuarios con Pago Activo</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Plan</th>
            <th>Acción</th>
        </tr>

        <?php 
        if ($resultado->num_rows > 0):
            while($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id_usuario'] ?></td>
                    <td><?= $row['nombres'] . " " . $row['apellidos'] ?></td>
                    <td><?= $row['correo'] ?></td>
                    <td><?= $row['plan'] ? $row['plan'] : "Sin plan" ?></td>

                    <td>
                        <a href="rutinas_personalizadas.php?id=<?= $row['id_usuario'] ?>" 
                        class="btn-bottom-right">&#8594;</a>
                    </td>
                </tr>
            <?php endwhile;
        else: ?>
            <tr>
                <td colspan="5" style="text-align:center; padding:20px;">No hay usuarios premium registrados.</td>
            </tr>
        <?php endif; ?>
    </table>
</section>

<footer>
    <p>© 2025 Vitafit Coach. Usuarios Premium.</p>
</footer>

</body>
</html>
