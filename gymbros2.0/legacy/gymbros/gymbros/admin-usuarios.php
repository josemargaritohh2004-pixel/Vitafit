<?php

// ¡NO DEBE HABER NADA ARRIBA DE ESTA ETIQUETA!

// =================================================================

// 1. CONEXIÓN A LA BASE DE DATOS

// =================================================================

$servername = "localhost";

$username = "root";      // Tu usuario de MySQL

$password = "";          // Tu contraseña (si tienes)

$database = "gymbros";   // Nombre de tu base de datos



$conn = new mysqli($servername, $username, $password, $database);



if ($conn->connect_error) {

    // En un entorno de producción, usa un mensaje más genérico

    die("Error de conexión: " . $conn->connect_error);

}



function sanitize_input($conn, $data) {

    // Saneamiento básico: quita espacios, barras y convierte caracteres especiales en entidades HTML

    $data = trim($data);

    $data = stripslashes($data);

    $data = htmlspecialchars($data);

    return $data;

}



// =================================================================

// 2. LÓGICA CRUD PARA USUARIOS

// =================================================================

$message = ''; 



if ($_SERVER["REQUEST_METHOD"] == "POST") {

    

    $action = isset($_POST['action']) ? sanitize_input($conn, $_POST['action']) : '';



    // --- Lógica de Creación/Actualización (Save/Update) ---

    if ($action == 'create' || $action == 'update') {

        // Recolección y saneamiento de datos comunes

        $nombres = sanitize_input($conn, $_POST['nombres']);

        $apellidos = sanitize_input($conn, $_POST['apellidos']);

        $correo = filter_var(sanitize_input($conn, $_POST['correo']), FILTER_VALIDATE_EMAIL);

        $rol = sanitize_input($conn, $_POST['rol']);

        $fecha_nacimiento = sanitize_input($conn, $_POST['fecha_nacimiento']);

        $sexo = sanitize_input($conn, $_POST['sexo']);

        $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';



        if (!$correo) {

            $message = "Error: El correo electrónico no es válido.";

        } else {

            

            if ($action == 'create') {

                if (empty($contrasena) || strlen($contrasena) < 6) {

                    $message = "Error: La contraseña debe tener al menos 6 caracteres y es obligatoria para la creación.";

                } else {

                    // Encriptación de la contraseña

                    $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

                    

                    $sql = "INSERT INTO usuarios (nombres, apellidos, fecha_nacimiento, sexo, correo, contrasena, rol) VALUES (?, ?, ?, ?, ?, ?, ?)";

                    $stmt = $conn->prepare($sql);

                    $stmt->bind_param("sssssss", $nombres, $apellidos, $fecha_nacimiento, $sexo, $correo, $hashed_password, $rol);



                    if ($stmt->execute()) {

                        $message = "Usuario '{$nombres} {$apellidos}' creado exitosamente. 🎉";

                    } else {

                        // Código de error 1062 es para duplicado de clave (ej. correo único)

                        if ($conn->errno == 1062) {

                             $message = "Error: El correo electrónico '{$correo}' ya está registrado.";

                        } else {

                            $message = "Error al crear usuario: " . $stmt->error;

                        }

                    }

                    $stmt->close();

                }



            } elseif ($action == 'update') {

                $id_usuario = (int)$_POST['id_usuario'];

                

                $sql = "UPDATE usuarios SET nombres=?, apellidos=?, fecha_nacimiento=?, sexo=?, correo=?, rol=? WHERE id_usuario=?";

                $params = [$nombres, $apellidos, $fecha_nacimiento, $sexo, $correo, $rol, $id_usuario];

                $types = "ssssssi";



                // Si se proporciona una nueva contraseña, la incluimos en el UPDATE

                if (!empty($contrasena)) {

                    if (strlen($contrasena) < 6) {

                        $message = "Error: La nueva contraseña debe tener al menos 6 caracteres.";

                        // Salir del update para no ejecutar la query

                        goto skip_update;

                    }

                    $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

                    $sql = "UPDATE usuarios SET nombres=?, apellidos=?, fecha_nacimiento=?, sexo=?, correo=?, contrasena=?, rol=? WHERE id_usuario=?";

                    $params = [$nombres, $apellidos, $fecha_nacimiento, $sexo, $correo, $hashed_password, $rol, $id_usuario];

                    $types = "sssssssi";

                }

                

                $stmt = $conn->prepare($sql);

                $stmt->bind_param($types, ...$params);

                

                if ($stmt->execute()) {

                    $message = "Usuario con ID $id_usuario actualizado exitosamente. 👍";

                } else {

                    if ($conn->errno == 1062) {

                        $message = "Error: El correo electrónico '{$correo}' ya está registrado.";

                    } else {

                        $message = "Error al actualizar usuario: " . $stmt->error;

                    }

                }

                $stmt->close();

            }

        }

    }

    

    // --- Lógica de Eliminación (Delete) ---

    skip_update: // Etiqueta para saltar la actualización si hay error en la contraseña

    if ($action == 'delete') {

        $id_usuario = (int)$_POST['id_usuario'];

        

        $sql = "DELETE FROM usuarios WHERE id_usuario = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $id_usuario);

        

        if ($stmt->execute()) {

            $message = "Usuario con ID $id_usuario eliminado. 🗑️";

        } else {

            $message = "Error al eliminar usuario: " . $stmt->error;

        }

        $stmt->close();

    }

}



// --- Lógica de Lectura (Read) ---

// Usamos CONCAT para mostrar nombre completo y CASE para el rol

$sql_read = "SELECT id_usuario, nombres, apellidos, correo, rol, DATE_FORMAT(fecha_nacimiento, '%Y-%m-%d') as fecha_nacimiento, sexo 

             FROM usuarios ORDER BY id_usuario DESC";

$result = $conn->query($sql_read);

$usuarios = [];

if ($result && $result->num_rows > 0) {

    while($row = $result->fetch_assoc()) {

        $usuarios[] = $row;

    }

}

$conn->close();



// =================================================================

// 3. PRESENTACIÓN HTML (Cambiado a PHP para ser dinámico)

// =================================================================

?>

<!doctype html>

<html lang="es">

<head>

    <meta charset="utf-8" />

    <meta name="viewport" content="width=device-width,initial-scale=1" />

    <title>Vitafit — Usuarios Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>

        :root{

            --bg:#0f1112;

            --panel:#151617;

            --muted:#a0a0a0;

            --accent: #557f3fff; /* ROJO BORGOÑA */

            --light-accent: #e74c3c; /* ROJO BRILLANTE */

            --card:#1a1b1c;

            --radius:12px;

        }

        *{box-sizing:border-box;}

        body{

            margin:0;

            font-family:"Montserrat",sans-serif;

            background:linear-gradient(180deg,#0d0e0f 0%,#111213 100%);

            color:#e9e9e9;

        }

        .navbar{

            display:flex;justify-content:space-between;align-items:center;

            padding:28px 48px;

        }

        .brand{font-weight:900;font-size:20px;color:var(--accent);}

        .navlinks{display:flex;gap:22px;align-items:center;}

        .navlinks a{color:#d6d6d6;text-decoration:none;font-size:14px;transition:color .3s;}

        .navlinks a:hover{color:var(--accent);}

        .btn-primary{

            background:var(--accent);color:#fff;padding:8px 16px;border-radius:999px;font-weight:700;

            text-decoration:none;transition:transform .3s,box-shadow .3s;border:none;cursor:pointer;

        }

        .btn-primary:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(204,51,51,0.4); background: var(--light-accent);}

        .section{padding:40px;}

        .section-title{font-size:28px;font-weight:800;margin-bottom:20px;}

        ul{list-style:none;padding:0;margin:0;}

        li{

            background:var(--card);padding:16px 20px;margin-bottom:12px;border-radius:var(--radius);

            display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 12px rgba(0,0,0,0.5);

        }

        .user-info{display:flex;flex-direction:column;}

        .small{color:var(--muted);font-size:13px;}

        .actions{display:flex;gap:10px;}

        .ghost-btn{

            background:transparent;border:1px solid var(--accent);

            padding:6px 10px;border-radius:10px;color:var(--accent);font-weight:600;cursor:pointer;

            transition:transform .3s,color .3s,border .3s;

        }

        .ghost-btn:hover{transform:translateY(-2px);color:#fff;border-color:var(--light-accent); background: var(--light-accent);}

        .modal{

            display:none;position:fixed;z-index:20;left:0;top:0;width:100%;height:100%;

            background-color:rgba(0,0,0,0.85);justify-content:center;align-items:center;

            backdrop-filter:blur(6px);

        }

        .modal-content{

            background:var(--card);padding:28px;border-radius:16px;width:85%;max-width:450px;text-align:center;color:#fff;

            position:relative;

        }

        .close{position:absolute;top:12px;right:20px;font-size:22px;color:var(--accent);cursor:pointer;}

        .footer{padding:30px 40px;color:var(--muted);font-size:14px;text-align:center;}

        

        /* Estilos para el formulario en modal */

        .modal-content input[type="text"],

        .modal-content input[type="email"],

        .modal-content input[type="date"],

        .modal-content input[type="password"],

        .modal-content select {

            padding: 10px;width: 100%;margin-bottom: 10px;border-radius: 8px;border: 1px solid var(--muted);

            background-color: var(--panel);color: #fff;

        }

        .modal-content label {

            display: block;text-align: left;margin: 10px 0 5px 0;font-weight: 500;

        }

        .alert-message {

            background-color: rgba(204,51,51,0.2); /* Fondo más claro para el mensaje */

            color: var(--light-accent);

            padding: 10px 20px;

            border-radius: 8px;margin-bottom: 20px;font-weight: 700;text-align: center;

        }

        /* Botón de Eliminar (color específico) */

        .btn-delete {

            background: #e74c3c !important; /* ROJO vivo para eliminar */

            border: none; 

            padding: 6px 10px !important; 

            font-size: 13px !important; 

        }

        .btn-delete:hover {

            background: #c0392b !important;

            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.4);

        }

    </style>

</head>

<body>

    <header class="navbar">

        <div class="brand">Vitafit Admin</div>

        <nav class="navlinks">

            <a href="admin-usuarios.php" style="color: var(--accent); border-bottom: 2px solid var(--accent);">Usuarios</a>

            <a href="admin-productos.php">Productos</a>

            <a href="index_admin.php" class="btn-primary">Volver al sitio</a>

        </nav>

    </header>



    <main>

        <section class="section">

            <h2 class="section-title">Gestión de usuarios</h2>



            <?php if (!empty($message)): ?>

                <div class="alert-message"><?php echo $message; ?></div>

            <?php endif; ?>



            <button class="btn-primary" onclick="abrirModal('crear-usuario')" style="margin-bottom: 20px;">+ Agregar Nuevo Usuario</button>



            <ul>

                <?php if (!empty($usuarios)): ?>

                    <?php foreach ($usuarios as $usuario): ?>

                        <li>

                            <div class="user-info">

                                <strong><?php echo htmlspecialchars($usuario['nombres'] . ' ' . $usuario['apellidos']); ?></strong>

                                <span class="small"><?php echo htmlspecialchars($usuario['correo']); ?> · <?php echo htmlspecialchars(ucfirst($usuario['rol'])); ?></span>

                            </div>

                            <div class="actions">

                                <button 

                                    class="ghost-btn" 

                                    onclick="abrirModalEdicion(

                                        <?php echo $usuario['id_usuario']; ?>,

                                        '<?php echo htmlspecialchars(addslashes($usuario['nombres'])); ?>',

                                        '<?php echo htmlspecialchars(addslashes($usuario['apellidos'])); ?>',

                                        '<?php echo htmlspecialchars($usuario['correo']); ?>',

                                        '<?php echo htmlspecialchars($usuario['rol']); ?>',

                                        '<?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?>',

                                        '<?php echo htmlspecialchars($usuario['sexo']); ?>'

                                    )">

                                    Editar

                                </button>

                                <form method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que quieres eliminar a <?php echo htmlspecialchars(addslashes($usuario['nombres'] . ' ' . $usuario['apellidos'])); ?>?');">

                                    <input type="hidden" name="action" value="delete">

                                    <input type="hidden" name="id_usuario" value="<?php echo $usuario['id_usuario']; ?>">

                                    <button type="submit" class="btn-primary btn-delete">Eliminar</button>

                                </form>

                            </div>

                        </li>

                    <?php endforeach; ?>

                <?php else: ?>

                    <li>No hay usuarios registrados.</li>

                <?php endif; ?>

            </ul>

        </section>



        <footer class="footer">

           Vitafit Administración © 2025

        </footer>

    </main>



    <div id="crear-usuario" class="modal">

        <div class="modal-content">

            <span class="close" onclick="cerrarModal('crear-usuario')">&times;</span>

            <h2>Crear Nuevo Usuario</h2>

            <form method="POST">

                <input type="hidden" name="action" value="create">

                

                <label for="create_nombres">Nombres</label>

                <input type="text" id="create_nombres" name="nombres" required>



                <label for="create_apellidos">Apellidos</label>

                <input type="text" id="create_apellidos" name="apellidos" required>



                <label for="create_correo">Correo Electrónico</label>

                <input type="email" id="create_correo" name="correo" required>



                <label for="create_contrasena">Contraseña (Mínimo 6 caracteres)</label>

                <input type="password" id="create_contrasena" name="contrasena" required minlength="6">



                <div style="display:flex; gap:10px;">

                    <div style="flex:1;">

                        <label for="create_fecha_nacimiento">Fecha Nacimiento</label>

                        <input type="date" id="create_fecha_nacimiento" name="fecha_nacimiento" required>

                    </div>

                    <div style="flex:1;">

                        <label for="create_sexo">Sexo</label>

                        <select id="create_sexo" name="sexo" required>

                            <option value="masculino">Masculino</option>

                            <option value="femenino">Femenino</option>

                            <option value="otro">Otro</option>

                        </select>

                    </div>

                </div>



                <label for="create_rol">Rol</label>
<select id="create_rol" name="rol" required>
    <option value="usuario">Usuario (Cliente)</option>
    <option value="coach">Coach</option>
    <option value="administrador">Administrador</option>
</select>


                <p style="margin-top:20px;"><button type="submit" class="btn-primary">Crear Usuario</button></p>

            </form>

        </div>

    </div>



    <div id="modal-edicion" class="modal">

        <div class="modal-content">

            <span class="close" onclick="cerrarModal('modal-edicion')">&times;</span>

            <h2 id="edit-title">Editar usuario: [Nombre]</h2>

            <form id="edit-form" method="POST">

                <input type="hidden" name="action" value="update">

                <input type="hidden" name="id_usuario" id="edit_id_usuario">



                <label for="edit_nombres">Nombres</label>

                <input type="text" id="edit_nombres" name="nombres" required>



                <label for="edit_apellidos">Apellidos</label>

                <input type="text" id="edit_apellidos" name="apellidos" required>



                <label for="edit_correo">Correo Electrónico</label>

                <input type="email" id="edit_correo" name="correo" required>



                <label for="edit_contrasena">Cambiar Contraseña (Dejar vacío para no cambiar)</label>

                <input type="password" id="edit_contrasena" name="contrasena" minlength="6">

                

                <div style="display:flex; gap:10px;">

                    <div style="flex:1;">

                        <label for="edit_fecha_nacimiento">Fecha Nacimiento</label>

                        <input type="date" id="edit_fecha_nacimiento" name="fecha_nacimiento" required>

                    </div>

                    <div style="flex:1;">

                        <label for="edit_sexo">Sexo</label>

                        <select id="edit_sexo" name="sexo" required>

                            <option value="masculino">Masculino</option>

                            <option value="femenino">Femenino</option>

                            <option value="otro">Otro</option>

                        </select>

                    </div>

                </div>



                <select id="edit_rol" name="rol" required>
    <option value="usuario">Usuario (Cliente)</option>
    <option value="coach">Coach</option>
    <option value="administrador">Administrador</option>
</select>




                <p style="margin-top:20px;"><button type="submit" class="btn-primary">Guardar cambios</button></p>

            </form>

        </div>

    </div>



    <script>

        function abrirModal(id){document.getElementById(id).style.display='flex';}

        function cerrarModal(id){document.getElementById(id).style.display='none';}

        window.onclick=e=>{

            document.querySelectorAll('.modal').forEach(m=>{

                if(e.target===m)m.style.display='none';

            })

        }

        

        function abrirModalEdicion(id, nombres, apellidos, correo, rol, fecha_nacimiento, sexo) {

            document.getElementById('edit-title').innerText = 'Editar usuario: ' + nombres + ' ' + apellidos;

            document.getElementById('edit_id_usuario').value = id;

            document.getElementById('edit_nombres').value = nombres;

            document.getElementById('edit_apellidos').value = apellidos;

            document.getElementById('edit_correo').value = correo;

            document.getElementById('edit_rol').value = rol;

            document.getElementById('edit_fecha_nacimiento').value = fecha_nacimiento;

            document.getElementById('edit_sexo').value = sexo;

            

            // Limpiar el campo de contraseña para que el usuario sepa que no se actualizará a menos que la cambie

            document.getElementById('edit_contrasena').value = ''; 



            abrirModal('modal-edicion');

        }

    </script>

</body>

</html>