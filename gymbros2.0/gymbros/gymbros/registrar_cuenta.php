<?php
// Este archivo asume que 'conexion.php' establece la conexión $conn.
include("conexion.php");

$mensaje = "";

// Si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Es buena práctica verificar si las variables POST existen antes de usarlas
    if (isset($_POST['nombres']) && isset($_POST['apellidos']) && isset($_POST['fecha_nacimiento']) && isset($_POST['sexo']) && isset($_POST['correo']) && isset($_POST['contrasena'])) {
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
        $sexo = $_POST['sexo'];
        $correo = $_POST['correo'];
        // 🔒 Encriptar la contraseña antes de guardar
        $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT); 

        // 1. Verificar si el correo ya existe usando prepared statements
        $verificar = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        if ($verificar) {
            $verificar->bind_param("s", $correo);
            $verificar->execute();
            $resultado = $verificar->get_result();

            if ($resultado->num_rows > 0) {
                $mensaje = "❌ El correo ya está registrado.";
            } else {
                // 2. Insertar nuevo usuario usando prepared statements
                $sql = $conn->prepare("INSERT INTO usuarios (nombres, apellidos, fecha_nacimiento, sexo, correo, contrasena)
                                             VALUES (?, ?, ?, ?, ?, ?)");

                if ($sql) {
                    $sql->bind_param("ssssss", $nombres, $apellidos, $fecha_nacimiento, $sexo, $correo, $contrasena);

                    if ($sql->execute()) {
                        // 🚀 CAMBIO: Redirigir a iniciar_sesion.php en lugar de iniciar sesión
                        header("Location: iniciar_sesion.php?registro=exitoso");
                        exit();
                    } else {
                        $mensaje = "⚠️ Error al registrar: " . $conn->error;
                    }
                    $sql->close();
                } else {
                    $mensaje = "⚠️ Error de preparación al insertar: " . $conn->error;
                }
            }
            $verificar->close();
        } else {
            $mensaje = "⚠️ Error de preparación al verificar: " . $conn->error;
        }

        if (isset($conn)) {
            // Asegúrate de que la conexión se cierre al final del POST si no hubo redirección
            // Si hubo redirección, el 'exit()' ya finalizó el script.
            if (!headers_sent()) {
                 $conn->close();
            }
        }

    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar cuenta | Vitafit</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#0f1112;
            --muted:#a0a0a0;
            --accent:#ffd800;
            --card:#1a1b1c;
            --radius:18px;
        }
        *{box-sizing:border-box;}
        body{
            margin:0;
            font-family: "Montserrat", sans-serif;
            background: linear-gradient(180deg,#0d0e0f 0%, #111213 100%);
            color:#e9e9e9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* --- Estilos de Login/Registro --- */
        .login-contenedor{ /* Main wrapper for max-width */
            width: 100%;
            max-width: 400px;
        }
        .login-caja{ /* The card style */
            background: var(--card);
            padding: 40px;
            border-radius: var(--radius);
            box-shadow: 0 8px 25px rgba(0,0,0,0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            text-align: center;
        }
        .login-caja h1{
            font-size: 24px;
            font-weight: 900;
            margin-bottom: 25px; 
            color: #fff;
        }
        .login-caja h1 span{
            color: var(--accent);
        }

        /* --- Input Group --- */
        .input-grupo{ /* Mapped from .campo */
            text-align: left;
            margin-bottom: 20px;
        }
        .input-grupo label{
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #d6d6d6;
            font-size: 14px;
        }
        /* Applied styles to both input and select elements */
        .input-grupo input, .input-grupo select{
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            background-color: #111213;
            color: #e9e9e9;
            font-size: 14px;
            font-family: "Montserrat", sans-serif;
            transition: border-color 0.3s, box-shadow 0.3s;
            /* Reset default select appearance */
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        .input-grupo input:focus, .input-grupo select:focus{
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255,216,0,0.3);
        }
        .input-grupo input::placeholder {
            color: var(--muted);
        }
        /* Custom select styling for a clean look */
        .input-grupo select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23a0a0a0'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z' clip-rule='evenodd' /%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 1.5em;
            padding-right: 30px; /* Make space for the icon */
        }

        /* --- Botón Principal (Mapped from .btn-principal) --- */
        .btn-login{
            width: 100%;
            background:var(--accent);
            color:#111;
            padding:12px 18px;
            border: none;
            border-radius:999px;
            font-weight:700;
            text-decoration:none;
            display:inline-block;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            margin-bottom: 20px;
            transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
            font-family: "Montserrat", sans-serif;
        }
        .btn-login:hover{
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(255,216,0,0.4);
            background: #ffde33;
        }

        /* --- Mensaje de error/exito --- */
        .mensaje{
            background: rgba(255, 0, 0, 0.1);
            color: #ff5555;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid rgba(255, 0, 0, 0.3);
            text-align: center;
        }

        /* --- Enlaces y extras --- */
        .btn-volver{
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            display: block;
            margin-bottom: 0; 
            transition: color 0.3s;
        }
        .btn-volver:hover{
            color: var(--accent);
        }
    </style>
</head>
<body>
    <div class="login-contenedor">
        <div class="login-caja">
            <h1>Crea tu cuenta <span>Vitafit</span></h1>

            <?php if ($mensaje != ""): ?>
                <div class="mensaje"><?php echo $mensaje; ?></div>
            <?php endif; ?>

            <form class="form-registro" method="POST" action="">
                
                <div class="input-grupo">
                    <label for="nombres">Nombres</label>
                    <input type="text" id="nombres" name="nombres" placeholder="Ingresa tus nombres" required>
                </div>

                <div class="input-grupo">
                    <label for="apellidos">Apellidos</label>
                    <input type="text" id="apellidos" name="apellidos" placeholder="Ingresa tus apellidos" required>
                </div>

                <div class="input-grupo">
                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                </div>

                <div class="input-grupo">
                    <label for="sexo">Sexo</label>
                    <select id="sexo" name="sexo" required>
                        <option value="">Selecciona una opción</option>
                        <option value="masculino">Masculino</option>
                        <option value="femenino">Femenino</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>

                <div class="input-grupo">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" placeholder="ejemplo@gmail.com" required>
                </div>

                <div class="input-grupo">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" placeholder="Crea una contraseña" required>
                </div>

                <button type="submit" class="btn-login">Registrarme</button>
                
                <a href="index.html" class="btn-volver">← Volver al inicio</a>
            </form>
        </div>
    </div>
</body>
</html>