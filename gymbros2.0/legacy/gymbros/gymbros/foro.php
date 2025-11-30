<?php
// foro.php (archivo único con: temas, respuestas, likes, search, pagination, upload imagen)
session_start();
require_once "conexion.php"; // tu conexión $conn

// CONFIG
$UPLOAD_DIR = __DIR__ . '/uploads';
$UPLOAD_URL = 'uploads'; // ruta relativa para <img src="">
$MAX_FILE_SIZE = 3 * 1024 * 1024; // 3MB
$ALLOWED_MIMES = ['image/jpeg','image/png','image/webp'];

// asegurarse uploads existe
if (!is_dir($UPLOAD_DIR)) {
    mkdir($UPLOAD_DIR, 0755, true);
}

// usuario logueado
$usuario_id = $_SESSION['id_usuario'] ?? null;
$usuario_nombre = $_SESSION['usuario'] ?? null;

// ---------- ACCIONES ---------- //

// 1) PUBLICAR TEMA (con imagen opcional)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nuevo_tema'])) {
    if (!$usuario_id) {
        $_SESSION['flash_error'] = 'Debes iniciar sesión para publicar un tema.';
        header("Location: foro.php");
        exit;
    }

    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');

    if ($titulo === '' || $contenido === '') {
        $_SESSION['flash_error'] = 'Título y descripción obligatorios.';
        header("Location: foro.php");
        exit;
    }

    // manejar subida de imagen
    $imagen_db = null;
    if (!empty($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['imagen'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['flash_error'] = 'Error al subir imagen.';
            header("Location: foro.php");
            exit;
        }
        if ($f['size'] > $MAX_FILE_SIZE) {
            $_SESSION['flash_error'] = 'Imagen demasiado grande (máx 3MB).';
            header("Location: foro.php");
            exit;
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $f['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $ALLOWED_MIMES)) {
            $_SESSION['flash_error'] = 'Tipo de imagen no permitido.';
            header("Location: foro.php");
            exit;
        }

        // generar nombre único
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION) ?: ($mime === 'image/png' ? 'png' : 'jpg');
        $safe = bin2hex(random_bytes(8)) . '.' . $ext;
        $dest = $UPLOAD_DIR . '/' . $safe;
        if (!move_uploaded_file($f['tmp_name'], $dest)) {
            $_SESSION['flash_error'] = 'Error al guardar la imagen.';
            header("Location: foro.php");
            exit;
        }
        $imagen_db = $safe;
    }

    $stmt = $conn->prepare("INSERT INTO foro_temas (id_usuario, titulo, contenido, imagen) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $usuario_id, $titulo, $contenido, $imagen_db);
    if (!$stmt->execute()) {
        $_SESSION['flash_error'] = 'Error al guardar tema: ' . $stmt->error;
        $stmt->close();
        header("Location: foro.php");
        exit;
    }
    $stmt->close();
    $_SESSION['flash_success'] = 'Tema publicado correctamente.';
    header("Location: foro.php");
    exit;
}

// 2) PUBLICAR RESPUESTA (parent_id opcional)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nueva_respuesta'])) {
    if (!$usuario_id) {
        $_SESSION['flash_error'] = 'Debes iniciar sesión para responder.';
        header("Location: foro.php");
        exit;
    }
    $id_tema = intval($_POST['id_tema'] ?? 0);
    $parent_id = isset($_POST['parent_id']) && intval($_POST['parent_id'])>0 ? intval($_POST['parent_id']) : null;
    $mensaje = trim($_POST['mensaje'] ?? '');
    if ($id_tema <= 0 || $mensaje === '') {
        $_SESSION['flash_error'] = 'Respuesta inválida.';
        header("Location: foro.php?tema={$id_tema}");
        exit;
    }
   $stmt = $conn->prepare("INSERT INTO foro_respuestas (id_tema, id_usuario, mensaje) VALUES (?, ?, ?)");

if (!$stmt) {
    die("Error en prepare (respuestas): " . $conn->error);
}

    $stmt->bind_param("iisi", $id_tema, $usuario_id, $mensaje, $parent_id);
    if (!$stmt->execute()) {
        $_SESSION['flash_error'] = 'Error al guardar respuesta: ' . $stmt->error;
        $stmt->close();
        header("Location: foro.php?tema={$id_tema}");
        exit;
    }
    $stmt->close();
    $_SESSION['flash_success'] = 'Respuesta publicada.';
    header("Location: foro.php?tema={$id_tema}");
    exit;
}

// 3) LIKE TEMA
if (isset($_GET['like_tema']) && $usuario_id) {
    $id_tema = intval($_GET['like_tema']);
    // insertar ignorando duplicados (unique constraint)
    $stmt = $conn->prepare("INSERT IGNORE INTO foro_temas_likes (id_tema, id_usuario) VALUES (?, ?)");
    $stmt->bind_param("ii", $id_tema, $usuario_id);
    $stmt->execute();
    // actualizar cuenta (opcional: mantener cuenta redundante)
    $stmt2 = $conn->prepare("UPDATE foro_temas SET likes = (SELECT COUNT(*) FROM foro_temas_likes WHERE id_tema = ?) WHERE id = ?");
    $stmt2->bind_param("ii", $id_tema, $id_tema);
    $stmt2->execute();
    header("Location: foro.php?tema={$id_tema}");
    exit;
}

// 4) LIKE RESPUESTA
if (isset($_GET['like_resp']) && $usuario_id) {
    $id_resp = intval($_GET['like_resp']);
    $stmt = $conn->prepare("INSERT IGNORE INTO foro_respuestas_likes (id_respuesta, id_usuario) VALUES (?, ?)");
    $stmt->bind_param("ii", $id_resp, $usuario_id);
    $stmt->execute();
    header("Location: " . ($_GET['return'] ?? 'foro.php'));
    exit;
}

// ---------- BUSCADOR Y PAGINACIÓN ---------- //
$q = trim($_GET['q'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 8;
$offset = ($page - 1) * $per_page;

// contar totales (con búsqueda opcional)
if ($q !== '') {
    $like = '%' . $q . '%';
    $count_stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM foro_temas ft
        JOIN usuarios u ON ft.id_usuario = u.id_usuario
        WHERE ft.titulo LIKE ? OR ft.contenido LIKE ? OR CONCAT(u.nombres,' ',u.apellidos) LIKE ?
    ");
    $count_stmt->bind_param("sss", $like, $like, $like);
    $count_stmt->execute();
    $total = $count_stmt->get_result()->fetch_assoc()['total'];
    $count_stmt->close();

    $stmt = $conn->prepare("
        SELECT ft.*, u.nombres, u.apellidos
        FROM foro_temas ft
        JOIN usuarios u ON ft.id_usuario = u.id_usuario
        WHERE ft.titulo LIKE ? OR ft.contenido LIKE ? OR CONCAT(u.nombres,' ',u.apellidos) LIKE ?
        ORDER BY ft.fecha DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("sssii", $like, $like, $like, $per_page, $offset);
    $stmt->execute();
    $temas_res = $stmt->get_result();
    $stmt->close();
} else {
    $total_res = $conn->query("SELECT COUNT(*) AS total FROM foro_temas");
    $total = $total_res->fetch_assoc()['total'];

    $stmt = $conn->prepare("
        SELECT ft.*, u.nombres, u.apellidos
        FROM foro_temas ft
        JOIN usuarios u ON ft.id_usuario = u.id_usuario
        ORDER BY ft.fecha DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("ii", $per_page, $offset);
    $stmt->execute();
    $temas_res = $stmt->get_result();
    $stmt->close();
}

$total_pages = max(1, ceil($total / $per_page));

// ---------- FUNCIONES AUX ---------- //
function avatar_for_user($row) {
    // recibe fila de usuario o array con 'avatar','nombres','apellidos'
    if (!empty($row['avatar'])) {
        return htmlspecialchars($row['avatar']);
    }
    $initials = '';
    $n = trim($row['nombres'] ?? $row['usuario'] ?? '');
    $a = trim($row['apellidos'] ?? '');
    if ($n !== '') {
        $initials .= mb_substr($n,0,1);
    }
    if ($a !== '') {
        $initials .= mb_substr($a,0,1);
    }
    return strtoupper($initials ?: 'U');
}

// ---------- VER TEMA (si ?tema=id) ---------- //
$view_tema = isset($_GET['tema']) ? intval($_GET['tema']) : 0;
$tema = null;
$respuestas = [];
if ($view_tema > 0) {
    $stmt = $conn->prepare("SELECT ft.*, u.nombres, u.apellidos, u.avatar FROM foro_temas ft JOIN usuarios u ON ft.id_usuario = u.id_usuario WHERE ft.id = ? LIMIT 1");
    $stmt->bind_param("i", $view_tema);
    $stmt->execute();
    $tema = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($tema) {
        // obtener respuestas y JOIN autor
        $stmt = $conn->prepare("
            SELECT fr.*, u.nombres, u.apellidos, u.avatar,
                   (SELECT COUNT(*) FROM foro_respuestas_likes l WHERE l.id_respuesta = fr.id) AS likes_count
            FROM foro_respuestas fr
            JOIN usuarios u ON fr.id_usuario = u.id_usuario
            WHERE fr.id_tema = ?
            ORDER BY fr.fecha ASC
        ");
        $stmt->bind_param("i", $view_tema);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $respuestas[] = $row;
        }
        $stmt->close();

        // preparar replies agrupadas por parent_id
        $replies_by_parent = [];
        foreach ($respuestas as $r) {
            $pid = $r['parent_id'] ?? null;
            if ($pid) $replies_by_parent[$pid][] = $r;
        }
    } else {
        $_SESSION['flash_error'] = 'Tema no encontrado.';
        header("Location: foro.php");
        exit;
    }
}

// ---------- FLASHS ----------
$flash_success = $_SESSION['flash_success'] ?? null;
$flash_error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Foro | GymBross</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
<style>
:root{
    --bg:#0f1112; --card:#1a1b1c; --accent:#ffd800; --muted:#9a9a9a; --radius:14px;
}
*{box-sizing:border-box}
body{margin:0;background:linear-gradient(180deg,#0d0e0f,#111213);font-family:"Montserrat",sans-serif;color:#e9e9e9}
header{display:flex;justify-content:space-between;align-items:center;padding:22px 36px;background:var(--bg);border-bottom:1px solid rgba(255,255,255,0.03)}
.logo{font-weight:900;font-size:20px} .logo span{color:var(--accent)}
nav ul{list-style:none;display:flex;gap:18px;margin:0;padding:0} nav a{color:#d6d6d6;text-decoration:none}
.container{max-width:1100px;margin:32px auto;padding:0 18px}
.row{display:flex;gap:28px}
.col-main{flex:2}
.col-side{flex:1;min-width:260px}
.card{background:var(--card);padding:18px;border-radius:var(--radius);box-shadow:0 6px 20px rgba(0,0,0,0.45);margin-bottom:18px}
.form-input, textarea.form-text {width:100%;padding:12px 14px;border-radius:10px;border:1px solid #262728;background:#0f1112;color:#fff;resize:vertical;outline:none;transition:0.18s}
.form-input:focus, textarea.form-text:focus{border-color:var(--accent);box-shadow:0 0 12px rgba(255,216,0,0.14)}
.btn{background:var(--accent);color:#111;border:none;padding:10px 14px;border-radius:10px;font-weight:800;cursor:pointer}
.small{font-size:13px;color:var(--muted)}
.flash-success{background:rgba(255,216,0,0.12);color:#fff;padding:10px;border-radius:8px;margin-bottom:12px}
.flash-error{background:rgba(255,80,80,0.08);color:#ffb3b3;padding:10px;border-radius:8px;margin-bottom:12px}

/* tema list */
.tema-item{display:flex;gap:14px;align-items:flex-start}
.tema-thumb{width:96px;height:72px;background:#121315;border-radius:8px;overflow:hidden;flex-shrink:0}
.tema-thumb img{width:100%;height:100%;object-fit:cover}
.tema-body{flex:1}
.tema-title{color:var(--accent);font-weight:800;margin:0 0 6px}
.tema-meta{color:var(--muted);font-size:13px;margin-bottom:8px}
.tema-excerpt{color:#d6d6d6}

/* respuesta */
.resp {background:#0e0f10;padding:10px;border-radius:8px;margin-bottom:10px}
.resp .meta{font-size:13px;color:var(--muted);margin-bottom:6px}
.avatar{width:40px;height:40px;border-radius:50%;background:#222;display:inline-flex;align-items:center;justify-content:center;font-weight:700;color:var(--accent);margin-right:10px}

/* reply box inline */
.reply-box{margin-left:48px;margin-top:8px}

/* pagination */
.pagination{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
.page-link{padding:8px 10px;background:#0f1113;border-radius:8px;color:#ddd;text-decoration:none}
.page-link.active{background:var(--accent);color:#111}

/* search */
.search-row{display:flex;gap:10px;margin-bottom:14px}
.search-row input{flex:1}

/* side */
.side-section h4{margin:0 0 12px 0;color:var(--accent)}
.user-mini{display:flex;gap:10px;align-items:center}

/* small helpers */
.like-btn{color:var(--accent);font-weight:700;text-decoration:none;margin-left:12px}
</style>
</head>
<body>

<header>
    <div class="logo">Gym<span>Bross</span></div>
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="producto.php">Productos</a></li>
            <li><a href="foro.php">Foro</a></li>
        </ul>
    </nav>
    <div>
        <?php if($usuario_id): 
            if (!$usuario_nombre) {
                // intentar obtener nombre
                $r = $conn->query("SELECT nombres, apellidos FROM usuarios WHERE id_usuario = ".intval($usuario_id)." LIMIT 1");
                if ($r && $row=$r->fetch_assoc()) $usuario_nombre = $row['nombres'].' '.$row['apellidos'];
            }
        ?>
            <span class="small">👋 <?php echo htmlspecialchars($usuario_nombre); ?></span>
            <a href="logout.php" class="small" style="margin-left:12px;color:#ffb3b3;text-decoration:none">Cerrar</a>
        <?php else: ?>
            <a href="iniciar_sesion.php" class="small" style="margin-right:12px;color:var(--accent)">Login</a>
            <a href="registrar_cuenta.php" class="small" style="color:var(--muted)">Registro</a>
        <?php endif;?>
    </div>
</header>

<div class="container">
    <?php if($flash_success): ?><div class="flash-success"><?php echo htmlspecialchars($flash_success); ?></div><?php endif; ?>
    <?php if($flash_error): ?><div class="flash-error"><?php echo htmlspecialchars($flash_error); ?></div><?php endif; ?>

    <div class="row">
        <div class="col-main">
            <div class="card">
                <form method="GET" class="search-row" action="foro.php">
                    <input type="text" name="q" class="form-input" placeholder="Buscar por título, contenido o autor..." value="<?php echo htmlspecialchars($q); ?>">
                    <button class="btn">Buscar</button>
                </form>

                <?php if($usuario_id): ?>
                <form method="POST" enctype="multipart/form-data" class="card" style="margin-bottom:18px">
                    <h3 style="margin-top:0;color:var(--accent)">Crear nuevo tema</h3>
                    <input type="text" name="titulo" class="form-input" placeholder="Tema" required>
                    <textarea name="contenido" class="form-text" rows="5" placeholder="Describe tu tema..." required></textarea>
                    <label class="small" style="display:block;margin-top:8px;margin-bottom:8px">Imagen (opcional, jpg/png/webp, máx 3MB)</label>
                    <input type="file" name="imagen" accept="image/*" class="form-input" style="padding:8px">
                    <button class="btn" name="nuevo_tema">Publicar Tema</button>
                </form>
                <?php else: ?>
                    <div class="card small">Inicia sesión para publicar temas, comentar o dar like.</div>
                <?php endif; ?>

                <?php
                // listar temas (desde $temas_res)
                while($t = $temas_res->fetch_assoc()):
                ?>
                    <div class="card tema-item">
                        <div class="tema-thumb">
                            <?php if(!empty($t['imagen'])): ?>
                                <img src="<?php echo htmlspecialchars($UPLOAD_URL . '/' . $t['imagen']); ?>" alt="">
                            <?php else: ?>
                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:var(--muted)">No imagen</div>
                            <?php endif; ?>
                        </div>

                        <div class="tema-body">
                            <a class="tema-title" href="foro.php?tema=<?php echo intval($t['id']); ?>"><?php echo htmlspecialchars($t['titulo']); ?></a>
                            <div class="tema-meta small">Publicado por <?php echo htmlspecialchars($t['nombres'].' '.$t['apellidos']); ?> • <?php echo $t['fecha']; ?> • <span style="color:var(--accent)"><?php echo intval($t['likes'] ?? 0); ?> 👍</span>
</div>
                            <div class="tema-excerpt"><?php echo htmlspecialchars(mb_strimwidth($t['contenido'],0,240,'...')); ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>

                <!-- paginación -->
                <div class="pagination">
                    <?php if($page>1): ?>
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page-1])); ?>">&lt; Prev</a>
                    <?php endif; ?>
                    <?php for($p=1;$p<=$total_pages;$p++): ?>
                        <a class="page-link <?php echo $p==$page ? 'active' : ''; ?>" href="?<?php echo http_build_query(array_merge($_GET,['page'=>$p])); ?>"><?php echo $p; ?></a>
                    <?php endfor; ?>
                    <?php if($page<$total_pages): ?>
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page+1])); ?>">Next &gt;</a>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <aside class="col-side">
            <div class="card side-section">
                <h4>Últimos comentarios</h4>
                <?php
                $c = $conn->query("SELECT r.*, u.nombres, u.apellidos, ft.titulo FROM foro_respuestas r JOIN usuarios u ON r.id_usuario=u.id_usuario JOIN foro_temas ft ON r.id_tema=ft.id ORDER BY r.fecha DESC LIMIT 6");
                while($cm = $c->fetch_assoc()):
                ?>
                    <div style="margin-bottom:10px">
                        <div class="user-mini">
                            <div class="avatar"><?php echo htmlspecialchars(mb_substr($cm['nombres'],0,1) . mb_substr($cm['apellidos'],0,1)); ?></div>
                            <div>
                                <div style="font-weight:700"><?php echo htmlspecialchars($cm['nombres'].' '.$cm['apellidos']); ?></div>
                                <div class="small">en <strong><?php echo htmlspecialchars(mb_strimwidth($cm['titulo'],0,24,'...')); ?></strong></div>
                                <div class="small" style="margin-top:6px;color:#cfcfcf"><?php echo htmlspecialchars(mb_strimwidth($cm['mensaje'],0,80,'...')); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="card side-section">
                <h4>Acciones</h4>
                <p class="small">Puedes buscar, publicar y responder. Las acciones requieren cuenta.</p>
            </div>
        </aside>
    </div>

    <!-- VISTA DE TEMA -->
    <?php if($view_tema && $tema): ?>
        <div class="card" style="margin-top:20px">
            <div style="display:flex;gap:12px;align-items:center">
                <?php if(!empty($tema['avatar'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($tema['avatar']); ?>" width="48" height="48" style="border-radius:50%">
                <?php else: ?>
                    <div class="avatar"><?php echo htmlspecialchars(mb_substr($tema['nombres'],0,1).mb_substr($tema['apellidos'],0,1)); ?></div>
                <?php endif; ?>
                <div>
                    <h2 style="margin:0;color:var(--accent)"><?php echo htmlspecialchars($tema['titulo']); ?></h2>
                    <div class="small">Por <?php echo htmlspecialchars($tema['nombres'].' '.$tema['apellidos']); ?> • <?php echo $tema['fecha']; ?></div>
                </div>
            </div>

            <?php if(!empty($tema['imagen'])): ?>
                <div style="margin-top:12px"><img src="<?php echo htmlspecialchars($UPLOAD_URL . '/' . $tema['imagen']); ?>" style="max-width:100%;border-radius:10px"></div>
            <?php endif; ?>

            <p style="margin-top:12px;white-space:pre-wrap"><?php echo nl2br(htmlspecialchars($tema['contenido'])); ?></p>

            <div style="margin-top:8px">
                <a class="like-btn" href="foro.php?like_tema=<?php echo $tema['id']; ?>">👍 Like (<?php echo intval($tema['likes'] ?? 0); ?>
)</a>
                <?php if(!$usuario_id): ?><span class="small" style="margin-left:12px;color:#bbb">Debes iniciar sesión para dar like</span><?php endif; ?>
            </div>

            <hr style="border:none;border-top:1px solid rgba(255,255,255,0.03);margin:14px 0">

            <h3 style="margin-top:0">Respuestas</h3>

            <?php
            // mostrar respuestas: primer nivel (parent_id IS NULL)
            foreach($respuestas as $r):
                if (!empty($r['parent_id'])) continue; // mostraremos parents primero
                $likes_count = intval($r['likes_count'] ?? 0);
            ?>
                <div class="resp">
                    <div style="display:flex;align-items:center">
                        <div class="avatar"><?php echo htmlspecialchars(mb_substr($r['nombres'],0,1).mb_substr($r['apellidos'],0,1)); ?></div>
                        <div>
                            <div style="font-weight:800"><?php echo htmlspecialchars($r['nombres'].' '.$r['apellidos']); ?></div>
                            <div class="meta"><?php echo $r['fecha']; ?></div>
                        </div>
                    </div>
                    <div style="margin-top:8px;white-space:pre-wrap"><?php echo nl2br(htmlspecialchars($r['mensaje'])); ?></div>
                    <div style="margin-top:8px">
                        <a class="like-btn" href="foro.php?like_resp=<?php echo $r['id']; ?>&return=<?php echo urlencode("foro.php?tema={$tema['id']}"); ?>">👍 <?php echo $likes_count; ?></a>
                        <?php if($usuario_id): ?>
                            <!-- reply inline -->
                            <a href="#" onclick="document.getElementById('reply-<?php echo $r['id']; ?>').style.display='block';return false" style="margin-left:12px" class="small">Responder</a>
                        <?php endif; ?>
                    </div>

                    <!-- replies -->
                    <?php
                  foreach($respuestas as $sub):
    if (($sub['parent_id'] ?? 0) == $r['id']):

                    ?>
                        <div class="reply-box">
                            <div class="resp" style="background:#0b0c0d">
                                <div style="display:flex;align-items:center">
                                    <div class="avatar"><?php echo htmlspecialchars(mb_substr($sub['nombres'],0,1).mb_substr($sub['apellidos'],0,1)); ?></div>
                                    <div>
                                        <div style="font-weight:800"><?php echo htmlspecialchars($sub['nombres'].' '.$sub['apellidos']); ?></div>
                                        <div class="meta"><?php echo $sub['fecha']; ?></div>
                                    </div>
                                </div>
                                <div style="margin-top:8px;white-space:pre-wrap"><?php echo nl2br(htmlspecialchars($sub['mensaje'])); ?></div>
                                <div style="margin-top:8px">
                                    <a class="like-btn" href="foro.php?like_resp=<?php echo $sub['id']; ?>&return=<?php echo urlencode("foro.php?tema={$tema['id']}"); ?>">👍</a>
                                </div>
                            </div>
                        </div>
                    <?php
                        endif;
                    endforeach;
                    ?>

                    <!-- reply form (hidden) -->
                    <?php if($usuario_id): ?>
                        <div id="reply-<?php echo $r['id']; ?>" style="display:none" class="reply-box">
                            <form method="POST">
                                <textarea name="mensaje" rows="3" class="form-text" placeholder="Responder..." required></textarea>
                                <input type="hidden" name="id_tema" value="<?php echo $tema['id']; ?>">
                                <input type="hidden" name="parent_id" value="<?php echo $r['id']; ?>">
                                <button class="btn" name="nueva_respuesta" style="margin-top:8px">Enviar respuesta</button>
                            </form>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>

            <!-- formulario respuesta al tema (parent_id NULL) -->
            <?php if($usuario_id): ?>
                <div style="margin-top:12px" class="card">
                    <form method="POST">
                        <textarea name="mensaje" class="form-text" rows="3" placeholder="Escribe tu respuesta..." required></textarea>
                        <input type="hidden" name="id_tema" value="<?php echo $tema['id']; ?>">
                        <button class="btn" name="nueva_respuesta" style="margin-top:8px">Responder</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="small">Debes <a href="iniciar_sesion.php" style="color:var(--accent)">iniciar sesión</a> para responder.</div>
            <?php endif; ?>

        </div>
    <?php endif; ?>

</div>
</body>
</html>
