<?php
// ¡NO DEBE HABER NADA ARRIBA DE ESTA ETIQUETA!
// =================================================================
// 1. CONEXIÓN A LA BASE DE DATOS
// =================================================================
// Asegúrate de que las credenciales son correctas antes de usar en producción
$servername = "localhost";
$username = "root";
$password = "";
$database = "gymbros";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

function sanitize_input($conn, $data) {
    $data = trim($data);
    $data = stripslashes($data);
    // Usa real_escape_string solo para la parte de la BD, htmlspecialchars es para la salida HTML
    $data = htmlspecialchars($data);
    return $data;
}

// =================================================================
// 2. LÓGICA CRUD (INSERCIÓN en 'imagen' y 'imagen_tipo')
// =================================================================
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Lógica de Subida de Archivo ---
    $datos_imagen = NULL;
    $imagen_tipo = NULL;
    $upload_ok = true;

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0 && $_FILES['imagen']['size'] > 0) {
        $file = $_FILES['imagen'];
        $allowed_types = ['image/jpeg', 'image/png'];
        $max_size = 5 * 1024 * 1024; // 5 MB

        if (in_array($file['type'], $allowed_types) && $file['size'] <= $max_size) {
            $datos_imagen = file_get_contents($file['tmp_name']);
            $imagen_tipo = $file['type'];
        } else {
            $message = "Error: Tipo de archivo no permitido (solo JPG/PNG) o tamaño excedido (máx 5MB).";
            $upload_ok = false;
        }
    }

    // --- Lógica de Creación/Actualización (Save/Update) ---
    if (isset($_POST['action']) && ($_POST['action'] == 'create' || $_POST['action'] == 'update') && $upload_ok) {
        // Sanitizar y obtener datos
        $nombre = sanitize_input($conn, $_POST['nombre']);
        $descripcion = sanitize_input($conn, $_POST['descripcion']);
        $precio = sanitize_input($conn, $_POST['precio']);
        $stock = (int)sanitize_input($conn, $_POST['stock']);
        $detalle_extra = sanitize_input($conn, $_POST['detalle_extra']);

        // Convertir precio en número flotante si es posible
        if (!is_numeric($precio)) $precio = 0.0;
        else $precio = (float)$precio;

        if ($_POST['action'] == 'create') {
            if ($datos_imagen === NULL) {
                $message = "Error: La imagen es requerida para la creación del producto.";
            } else {
                // Prepara la consulta usando ? para los datos binarios
                $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, detalle_extra, imagen, imagen_tipo) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                // Usar 'b' para el tipo de BLOB (datos_imagen)
                $stmt->bind_param("sssdibs", $nombre, $descripcion, $precio, $stock, $detalle_extra, $datos_imagen, $imagen_tipo);

                // Ejecutar la inserción
                if ($stmt->execute()) {
                    $message = "Producto creado exitosamente. 🎉";
                } else {
                    $message = "Error al crear producto: " . $stmt->error;
                }
                $stmt->close();
            }

        } elseif ($_POST['action'] == 'update') {
            $id_producto = (int)$_POST['id_producto'];
            
            if ($datos_imagen !== NULL) {
                // Actualizar incluyendo la nueva imagen y tipo
                $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, detalle_extra=?, imagen=?, imagen_tipo=? WHERE id_producto=?";
                $stmt = $conn->prepare($sql);
                // Usar 'b' para el tipo de BLOB (datos_imagen)
                $stmt->bind_param("ssdibsi", $nombre, $descripcion, $precio, $stock, $detalle_extra, $datos_imagen, $imagen_tipo, $id_producto);
            } else {
                // Actualizar sin tocar la imagen
                $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, detalle_extra=? WHERE id_producto=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdssi", $nombre, $descripcion, $precio, $stock, $detalle_extra, $id_producto);
            }

            if ($stmt->execute()) {
                $message = "Producto con ID $id_producto actualizado exitosamente. 👍";
            } else {
                $message = "Error al actualizar producto: " . $stmt->error;
            }
            $stmt->close();
        }
    }

    // --- Lógica de Eliminación (Delete) ---
    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        $id_producto = (int)$_POST['id_producto'];
        $sql = "DELETE FROM productos WHERE id_producto = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_producto);
        if ($stmt->execute()) {
            $message = "Producto con ID $id_producto eliminado. 🗑️";
        } else {
            $message = "Error al eliminar producto: " . $stmt->error;
        }
        $stmt->close();
    }
}

// --- Lógica de Lectura (Read) ---
$sql_read = "SELECT id_producto, nombre, precio, stock, descripcion, detalle_extra, imagen_tipo FROM productos ORDER BY id_producto DESC";
$result = $conn->query($sql_read);
$productos = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }
}
$conn->close();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Vitafit — Productos Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    <style>
        :root{
            --bg:#0f1112;--panel:#151617;--muted:#a0a0a0;
            --accent: #557f3fff; /* Rojo para acento de productos */
            --light-accent: #e74c3c;
            --card:#1a1b1c;--radius:12px;
        }
        *{box-sizing:border-box;}
        body{
            margin:0;
            font-family:"Montserrat",sans-serif;
            background:linear-gradient(180deg,#0d0e0f 0%,#111213 100%);
            color:#e9e9e9;
            /* CLAVE: Espacio superior para el header fijo */
            padding-top: 84px; 
        }

/* ------------------------------------------- */
/* --- HEADER y NAV (Modificado para responsividad) --- */
/* ------------------------------------------- */
        .navbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:28px 48px;
            /* CLAVE: Header fijo */
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            background-color: var(--bg);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            z-index: 100;
            min-height: 84px;
        }
        .brand{
            font-weight:900;
            font-size:20px;
            color:var(--accent);
            z-index: 10;
        }
        .navlinks{
            display:flex;
            gap:22px;
            align-items:center;
            z-index: 10;
        }
        .navlinks a{
            color:#d6d6d6;
            text-decoration:none;
            font-size:14px;
            transition:color .3s;
        }
        .navlinks a:hover{color:var(--accent);}
        .navlinks a[style*="border-bottom"] { /* Estilo para el enlace activo */
            font-weight: 700;
        }
        
        /* Botón de Menú Hamburguesa (Oculto en desktop) */
        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--accent);
            z-index: 20;
            order: 2;
        }

/* --- Estilos Generales --- */
        .btn-primary{background:var(--accent);color:#fff;padding:8px 16px;border-radius:999px;font-weight:700;text-decoration:none;transition:transform .3s,box-shadow .3s;border:none;cursor:pointer; display: inline-block;}
        .btn-primary:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(204,51,51,0.4); background: var(--light-accent);}
        .section{padding:40px; max-width: 1200px; margin: 0 auto;}
        .section-title{font-size:28px;font-weight:800;margin-bottom:20px;}
        ul{list-style:none;padding:0;margin:0;}
        li{background:var(--card);padding:16px 20px;margin-bottom:12px;border-radius:var(--radius);display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 12px rgba(0,0,0,0.5);}
        .product-details{display:flex;align-items:center;max-width:60%;}
        .product-details .list-image{width:40px;height:40px;object-fit:contain;border-radius:6px;margin-right:15px;opacity:0.7;border:1px solid rgba(255,255,255,0.05);background-color:#0d0e0f;}
        .user-info{display:flex;flex-direction:column;}
        .small{color:var(--muted);font-size:13px;}
        .actions{display:flex;gap:10px;}
        .ghost-btn{background:transparent;border:1px solid var(--accent);padding:6px 10px;border-radius:10px;color:var(--accent);font-weight:600;cursor:pointer;transition:transform .3s,color .3s,border .3s;}
        .ghost-btn:hover{transform:translateY(-2px);color:#fff;border-color:var(--light-accent); background: var(--light-accent);}
        .modal{display:none;position:fixed;z-index:20;left:0;top:0;width:100%;height:100%;background-color:rgba(0,0,0,0.85);justify-content:center;align-items:center;backdrop-filter:blur(6px);}
        .modal-content{background:var(--card);padding:28px;border-radius:16px;width:85%;max-width:450px;text-align:center;color:#fff;position:relative; max-height: 90vh; overflow-y: auto;}
        .close{position:absolute;top:12px;right:20px;font-size:22px;color:var(--accent);cursor:pointer;}
        .footer{padding:30px 40px;color:var(--muted);font-size:14px;text-align:center;}
        .modal-content input[type="text"],.modal-content textarea,.modal-content input[type="number"],.modal-content input[type="file"]{padding:10px;width:100%;margin-bottom:10px;border-radius:8px;border:1px solid var(--muted);background-color:var(--panel);color:#fff;}
        .modal-content label{display:block;text-align:left;margin:10px 0 5px 0;font-weight:500;}
        .alert-message{background-color:rgba(204,51,51,0.2);color:var(--light-accent);padding:10px 20px;border-radius:8px;margin-bottom:20px;font-weight:700;text-align:center;}
        .current-image{display:block;text-align:left;margin-bottom:10px;font-size:13px;color:var(--muted);}
        .current-image img{max-width:100%;height:auto;margin-top:10px;border-radius:8px;border:1px solid var(--muted);opacity:0.8;}
        .btn-delete{background:#e74c3c !important;border:none;padding:6px 10px !important;font-size:13px !important;}
        .btn-delete:hover{background:#c0392b !important;box-shadow:0 4px 12px rgba(231,76,60,0.4);}
        
/* ------------------------------------------- */
/* --- MEDIA QUERIES (RESPONSIVIDAD) --- */
/* ------------------------------------------- */
        @media (max-width: 768px) {
            /* CLAVE: Ajustamos el padding-top del body para compensar el header más pequeño */
            body {
                padding-top: 60px; 
            }
            
            /* Header base */
            .navbar {
                padding: 15px 20px; 
                min-height: 60px;
                flex-direction: row; 
            }
            
            /* Botón de Menú Hamburguesa (Hacerlo visible) */
            .menu-toggle {
                display: block; 
            }

            /* Ocultar elementos de navegación principales */
            .navlinks {
                display: none; 
                width: 100%; 
                position: absolute;
                top: 58px; /* Posición debajo del header */
                left: 0;
                background: var(--panel); 
                border-radius: 0 0 var(--radius) var(--radius); 
                padding: 15px 20px;
                box-shadow: 0 10px 20px rgba(0,0,0,0.5);
                z-index: 99; 
                flex-direction: column; /* Vertical */
                align-items: flex-start;
                gap: 15px;
            }
            /* Menú activo (visible) */
            .navlinks.active {
                display: flex !important;
            }
            .navlinks a {
                font-size: 16px; 
            }
            .navlinks .btn-primary {
                margin-top: 5px;
            }

            /* Sección de Contenido */
            .section {
                padding: 20px;
            }
            .section-title {
                font-size: 24px;
            }
            
            /* Lista de Productos */
            li {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                padding: 15px;
            }
            .product-details {
                max-width: 100%;
                width: 100%;
            }
            .actions {
                width: 100%;
                justify-content: space-around;
            }
            .ghost-btn, .btn-primary, .btn-delete {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <a href="index_admin.php" class="brand-link">
    <div class="brand">Vitafit Admin</div>
</a>
        
        <div class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </div>

        <nav class="navlinks" id="mainNav">
            <a href="admin-usuarios.php">Usuarios</a>
            <a href="admin-productos.php" style="color: var(--accent); border-bottom: 2px solid var(--accent);">Productos</a>
            <a href="index_admin.php" class="btn-primary">Volver al Dashboard</a>
        </nav>
    </header>

    <main>
        <section class="section">
            <h2 class="section-title">Gestión de productos</h2>

            <?php if (!empty($message)): ?>
                <div class="alert-message"><?php echo $message; ?></div>
            <?php endif; ?>

            <button class="btn-primary" onclick="abrirModal('crear-producto')" style="margin-bottom:20px;">+ Agregar Nuevo Producto</button>

            <ul>
                <?php if (!empty($productos)): ?>
                    <?php foreach ($productos as $producto): ?>
                        <li>
                            <div class="product-details">
                                <img src="mostrar_imagen.php?id=<?php echo $producto['id_producto']; ?>" alt="Imagen de <?php echo htmlspecialchars($producto['nombre']); ?>" class="list-image">
                                <div class="user-info">
                                    <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong>
                                    <span class="small">Stock: <?php echo htmlspecialchars($producto['stock']); ?> · Precio: $<?php echo htmlspecialchars($producto['precio']); ?></span>
                                </div>
                            </div>
                            <div class="actions">
                                <button class="ghost-btn" onclick="abrirModalEdicion(<?php echo $producto['id_producto']; ?>,'<?php echo htmlspecialchars(addslashes($producto['nombre'])); ?>','<?php echo htmlspecialchars(addslashes($producto['descripcion'])); ?>','<?php echo htmlspecialchars($producto['precio']); ?>','<?php echo htmlspecialchars($producto['stock']); ?>','<?php echo htmlspecialchars(addslashes($producto['detalle_extra'])); ?>')">Editar</button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar <?php echo htmlspecialchars(addslashes($producto['nombre'])); ?>?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                                    <button type="submit" class="btn-primary btn-delete">Eliminar</button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>No hay productos registrados.</li>
                <?php endif; ?>
            </ul>
        </section>
        <footer class="footer">Vitafit Administración © 2025</footer>
    </main>

    <div id="crear-producto" class="modal">
        <div class="modal-content">
            <span class="close" onclick="cerrarModal('crear-producto')">&times;</span>
            <h2>Crear Nuevo Producto</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="create">
                <label for="create_nombre">Nombre</label>
                <input type="text" id="create_nombre" name="nombre" required>
                <label for="create_descripcion">Descripción</label>
                <textarea id="create_descripcion" name="descripcion"></textarea>
                <label for="create_detalle_extra">Detalle Extra</label>
                <input type="text" id="create_detalle_extra" name="detalle_extra">
                <label for="create_imagen">Imagen (JPG, PNG)</label>
                <input type="file" id="create_imagen" name="imagen" accept="image/jpeg, image/png" required>
                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label for="create_precio">Precio ($)</label>
                        <input type="number" step="0.01" id="create_precio" name="precio" required>
                    </div>
                    <div style="flex:1;">
                        <label for="create_stock">Stock</label>
                        <input type="number" id="create_stock" name="stock" required>
                    </div>
                </div>
                <p style="margin-top:20px;"><button type="submit" class="btn-primary">Crear Producto</button></p>
            </form>
        </div>
    </div>

    <div id="modal-edicion" class="modal">
        <div class="modal-content">
            <span class="close" onclick="cerrarModal('modal-edicion')">&times;</span>
            <h2 id="edit-title">Editar producto</h2>
            <form id="edit-form" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id_producto" id="edit_id_producto">
                <label for="edit_nombre">Nombre</label>
                <input type="text" id="edit_nombre" name="nombre" required>
                <label for="edit_descripcion">Descripción</label>
                <textarea id="edit_descripcion" name="descripcion"></textarea>
                <label for="edit_detalle_extra">Detalle Extra</label>
                <input type="text" id="edit_detalle_extra" name="detalle_extra">
                <label>Imagen Actual</label>
                <div class="current-image">
                    <img id="edit_current_image" src="" alt="Imagen actual">
                    <span>Para cambiar, selecciona un nuevo archivo.</span>
                </div>
                <label for="edit_imagen">Cambiar Imagen (JPG, PNG)</label>
                <input type="file" id="edit_imagen" name="imagen" accept="image/jpeg, image/png">
                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label for="edit_precio">Precio ($)</label>
                        <input type="number" step="0.01" id="edit_precio" name="precio" required>
                    </div>
                    <div style="flex:1;">
                        <label for="edit_stock">Stock</label>
                        <input type="number" id="edit_stock" name="stock" required>
                    </div>
                </div>
                <p style="margin-top:20px;"><button type="submit" class="btn-primary">Guardar cambios</button></p>
            </form>
        </div>
    </div>

    <script>
        // Lógica del Menú Hamburguesa
        document.addEventListener("DOMContentLoaded", function() {
            const menuToggle = document.getElementById('menuToggle');
            const mainNav = document.getElementById('mainNav');

            if (menuToggle && mainNav) {
                menuToggle.addEventListener('click', function() {
                    mainNav.classList.toggle('active');
                });
            }
        });
        
        // Lógica de Modales (Sin cambios)
        function abrirModal(id){document.getElementById(id).style.display='flex';}
        function cerrarModal(id){document.getElementById(id).style.display='none';}
        window.onclick=e=>{document.querySelectorAll('.modal').forEach(m=>{if(e.target===m)m.style.display='none';})}
        function abrirModalEdicion(id,nombre,descripcion,precio,stock,detalle_extra){
            document.getElementById('edit-title').innerText='Editar producto: '+nombre;
            document.getElementById('edit_id_producto').value=id;
            document.getElementById('edit_nombre').value=nombre;
            document.getElementById('edit_descripcion').value=descripcion;
            document.getElementById('edit_precio').value=precio;
            document.getElementById('edit_stock').value=stock;
            document.getElementById('edit_detalle_extra').value=detalle_extra;
            document.getElementById('edit_current_image').src='mostrar_imagen.php?id='+id;
            abrirModal('modal-edicion');
        }
    </script>
</body>
</html>