<?php
include("conexion.php");

session_start();
$mensaje = "";

// Verificar si viene de un registro exitoso (desde el enlace de registrar_cuenta.php)
if (isset($_GET['registro']) && $_GET['registro'] === 'exitoso') {
    $mensaje = "✅ ¡Cuenta creada con éxito! Por favor, inicia sesión con tus nuevas credenciales.";
}

// Si el formulario de login fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['email'];
    $contrasena = $_POST['password'];

    // Consultar si el correo existe y obtener también el rol
$sql = $conn->prepare("SELECT id_usuario, nombres, contrasena, rol FROM usuarios WHERE correo = ?");
    $sql->bind_param("s", $correo);
    $sql->execute();
    $resultado = $sql->get_result();

    // Sobreescribir el mensaje anterior si el login falla
    if (!isset($_GET['registro'])) {
        $mensaje = "❌ El correo o la contraseña son incorrectos."; 
    } else {
        // Mantiene el mensaje de éxito si el login falla en el primer intento después del registro.
        // O podrías establecer: $mensaje = "❌ Intento fallido. El correo o la contraseña son incorrectos.";
        // Lo mantendremos simple para que el mensaje de error de login sea el dominante.
         $mensaje = "❌ El correo o la contraseña son incorrectos."; 
    }


    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Verificar la contraseña
        if (password_verify($contrasena, $usuario['contrasena'])) {
            // Iniciar sesión
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['usuario'] = $usuario['nombres'];
            $_SESSION['plan'] = $usuario['plan'];
            $_SESSION['pago'] = $usuario['pago'];
            $_SESSION['rol'] = $usuario['rol']; // Guardar el rol en la sesión
            
            // Redirección según rol
            if ($_SESSION['rol'] === 'administrador') {
                header("Location: index_admin.php");
            } elseif ($_SESSION['rol'] === 'coach') {
                header("Location: index_coach.php");
            } else {
                header("Location: index.php");
            }
            exit();
        }
    }

    if (isset($sql)) {
         $sql->close();
    }
   
}

if (isset($conn)) {
    // Cerrar la conexión si existe
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Iniciar sesión | Vitafit</title>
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

        /* --- Estilos de Login --- */
        .login-contenedor{
            width: 100%;
            max-width: 400px;
        }
        .login-caja{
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
            margin-bottom: 8px;
            color: #fff;
        }
        .login-caja h1 span{
            color: var(--accent);
        }
        .login-caja p{
            color: var(--muted);
            font-size: 14px;
            margin-top: 0;
            margin-bottom: 30px;
        }

        /* --- Input Group --- */
        .input-grupo{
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
        .input-grupo input{
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            background-color: #111213;
            color: #e9e9e9;
            font-size: 14px;
            font-family: "Montserrat", sans-serif;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .input-grupo input:focus{
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255,216,0,0.3);
        }
        .input-grupo input::placeholder {
            color: var(--muted);
        }

        /* --- Botón Principal --- */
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
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
        }
        
        /* Estilo para mensajes de Error */
        .mensaje.error {
            background: rgba(255, 0, 0, 0.1);
            color: #ff5555;
            border: 1px solid rgba(255, 0, 0, 0.3);
        }
        
        /* Estilo para mensajes de Éxito (nuevo) */
        .mensaje.exito {
            background: rgba(0, 255, 0, 0.1);
            color: #55ff55;
            border: 1px solid rgba(0, 255, 0, 0.3);
        }

        /* --- Enlaces y extras --- */
        .btn-volver{
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            display: block;
            margin-bottom: 25px;
            transition: color 0.3s;
        }
        .btn-volver:hover{
            color: var(--accent);
        }
        .extras{
            margin-top: 20px;
            font-size: 13px;
        }
        .extras a{
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        .extras a:hover{
            color: #ffde33;
            text-decoration: underline;
        }
        .extras p{
            color: #d6d6d6;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="login-contenedor">
        <div class="login-caja">
            <h1>Bienvenido a <span>Vitafit</span></h1>
            <p>Inicia sesión para continuar con tu entrenamiento</p>

            <?php 
            // Determinar la clase del mensaje para mostrar el estilo correcto
            $clase_mensaje = "";
            if ($mensaje != "") {
                $clase_mensaje = (isset($_GET['registro']) && $_GET['registro'] === 'exitoso') ? "mensaje exito" : "mensaje error";
            }
            ?>

            <?php if ($mensaje != ""): ?>
                <div class="<?php echo $clase_mensaje; ?>"><?php echo $mensaje; ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="input-grupo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com" required>
                </div>

                <div class="input-grupo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Iniciar sesión</button>
            </form>

            <a href="index.php" class="btn-volver">← Volver al inicio</a>
            <div class="extras">
                <a href="#">¿Olvidaste tu contraseña?</a>
                <p>¿No tienes cuenta? <a href="registrar_cuenta.php">Regístrate aquí</a></p>
            </div>
        </div>
    </div>
</body>
</html>