<?php
// --- 1. CONEXIÓN A LA BASE DE DATOS ---
$servername = "localhost";
$username = "root";      
$password = "";          
$database = "gymbros";  

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// --- 2. CONSULTA SQL PARA OBTENER PRODUCTOS ---
// ❌ Tenías una coma extra antes de FROM que rompía la consulta.
$sql = "SELECT id_producto, nombre, descripcion, precio, detalle_extra FROM productos";
$result = $conn->query($sql);

$productos = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }
}

$highlight_id = 3; 
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Vitafit — Productos recomendados</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#0f1112;
            --panel:#151617;
            --muted:#a0a0a0;
            --accent:#ffd800;
            --card:#1a1b1c;
            --glass: rgba(255,255,255,0.04);
            --radius:18px;
        }
        *{box-sizing:border-box;}
        body{
            margin:0;
            font-family:"Montserrat",sans-serif;
            background:linear-gradient(180deg,#0d0e0f 0%,#111213 100%);
            color:#e9e9e9;
        }
        .navbar{display:flex;align-items:center;justify-content:space-between;padding:28px 48px;gap:24px;}
        .brand{font-weight:900;font-size:20px;color:var(--accent);}
        .navlinks{display:flex;gap:22px;align-items:center;}
        .navlinks a{color:#d6d6d6;text-decoration:none;font-size:14px;transition:color .3s;}
        .navlinks a:hover{color:var(--accent);}
        .btn-primary{background:var(--accent);color:#111;padding:10px 18px;border-radius:999px;font-weight:700;text-decoration:none;display:inline-block;transition:transform .3s,box-shadow .3s,background .3s;}
        .btn-primary:hover{transform:translateY(-3px);box-shadow:0 6px 15px rgba(255,216,0,0.4);background:#ffde33;}
        .hero{display:flex;gap:40px;padding:40px 60px;align-items:center;min-height:320px;}
        .hero-left{flex:1;max-width:780px;}
        .hero-title{font-size:56px;line-height:1;font-weight:900;color:var(--accent);margin:0 0 18px 0;}
        .hero-sub{color:var(--muted);max-width:600px;margin-bottom:24px;}
        .hero-features{display:flex;gap:20px;margin-top:28px;}
        .feature{display:flex;gap:12px;align-items:center;color:var(--muted);font-size:14px;}
        .feature .icon{width:36px;height:36px;background:var(--glass);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--accent);}
        .section{padding:60px;}
        .section-title{font-size:28px;font-weight:800;margin-bottom:28px;}
        .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;}
        .card{background:linear-gradient(180deg,rgba(255,255,255,0.02),transparent);border-radius:16px;padding:22px;min-height:220px;display:flex;flex-direction:column;justify-content:space-between;box-shadow:0 6px 18px rgba(0,0,0,0.6);position:relative;overflow:hidden;}
        .card.highlight{background:linear-gradient(180deg,rgba(255,216,0,0.12),rgba(255,216,0,0.04));}
        .card h3{margin:0;font-size:18px;font-weight:800;}
        .card p{margin:10px 0 0;color:var(--muted);font-size:13px;}
        .card-bottom{display:flex;align-items:center;justify-content:space-between;margin-top:18px;gap:10px;flex-wrap:wrap;}
        .price{font-weight:900;font-size:18px;}
        .small{color:var(--muted);font-size:12px;}
        .ghost-btn{background:transparent;border:1px solid rgba(255,255,255,0.06);padding:8px 12px;border-radius:10px;color:var(--muted);text-decoration:none;font-weight:600;cursor:pointer;transition:transform .3s,color .3s,border .3s;}
        .ghost-btn:hover{transform:translateY(-3px);color:var(--accent);border-color:var(--accent);}
        .footer{padding:40px 60px;color:var(--muted);font-size:14px;}
        .modal{display:none;position:fixed;z-index:20;left:0;top:0;width:100%;height:100%;background-color:rgba(0,0,0,0.85);justify-content:center;align-items:center;backdrop-filter:blur(6px);}
        .modal-content{background:var(--card);padding:32px;border-radius:18px;width:85%;max-width:600px;color:#fff;text-align:center;position:relative;box-shadow:0 0 25px rgba(0,0,0,0.6);}
        .modal-content img{width:100%;border-radius:12px;margin-bottom:18px;filter:brightness(0.9);}
        .close{position:absolute;top:15px;right:25px;font-size:22px;color:var(--accent);cursor:pointer;}
        @media(max-width:880px){.hero{padding:28px}.hero-title{font-size:36px}.navbar{padding:18px}}
    </style>
</head>
<body>
<header class="navbar">
    <div class="brand">Vitafit</div>
    <nav class="navlinks">
        <a href="index.html">Inicio</a>
        <a href="clases.html">Clases</a>
        <a href="productos.php">Productos</a>
        <a href="contacto.html">Contacto</a>
        <a class="btn-primary" href="https://tienda.gymbros.com">Tienda</a>
    </nav>
</header>

<main>
    <section class="hero">
        <div class="hero-left">
            <h1 class="hero-title">Equipamiento y suplementos para tu progreso</h1>
            <p class="hero-sub">Explora nuestros productos más recomendados para mejorar fuerza, resistencia y recuperación. Diseñados para acompañarte en cada entrenamiento.</p>
            <div class="hero-features">
                <div class="feature"><div class="icon">💪</div>Calidad profesional</div>
                <div class="feature"><div class="icon">⚡</div>Máximo rendimiento</div>
                <div class="feature"><div class="icon">🛡️</div>Garantía asegurada</div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Productos recomendados</h2>
        <div class="cards">
        <?php if (!empty($productos)): ?>
            <?php foreach ($productos as $producto): 
                $clase_highlight = ($producto['id_producto'] == $highlight_id) ? ' highlight' : '';
                $modal_id = strtolower(str_replace(' ', '', $producto['nombre']));
                $boton_texto = ($producto['id_producto'] == $highlight_id) ? 'Oferta' : 'Comprar';
                $ghost_btn_texto = ($producto['id_producto'] == $highlight_id) ? 'Ver más' : 'Detalles';
            ?>
            <article class="card<?php echo $clase_highlight; ?>">
                <img src="mostrar_imagen.php?id=<?php echo $producto['id_producto']; ?>" 
                     alt="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                     style="width:100%;border-radius:10px;margin-bottom:10px;">
                <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                <p><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 75)) . '...'; ?></p>
                <div class="card-bottom">
                    <div>
                        <div class="price">$<?php echo number_format($producto['precio'], 2); ?></div>
                        <div class="small"><?php echo htmlspecialchars($producto['detalle_extra']); ?></div>
                    </div>
                    <div style="display:flex;gap:10px;">
                        <button class="ghost-btn" onclick="abrirModal('<?php echo $modal_id; ?>')"><?php echo $ghost_btn_texto; ?></button>
                        <a class="btn-primary" href="https://tienda.gymbros.com/producto/<?php echo $producto['id_producto']; ?>"><?php echo $boton_texto; ?></a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay productos disponibles en este momento.</p>
        <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:20px;">
            <div><strong>Vitafit</strong> · Tu tienda de equipamiento fitness.</div>
            <div>
                <a href="politicas.html" style="color:var(--muted);text-decoration:none;">Política de privacidad</a> |
                <a href="contacto.html" style="color:var(--muted);text-decoration:none;">Contacto</a>
            </div>
        </div>
    </footer>
</main>

<?php foreach ($productos as $producto): 
    $modal_id = strtolower(str_replace(' ', '', $producto['nombre']));
?>
<div id="<?php echo $modal_id; ?>" class="modal">
    <div class="modal-content">
        <span class="close" onclick="cerrarModal('<?php echo $modal_id; ?>')">&times;</span>
        <img src="mostrar_imagen.php?id=<?php echo $producto['id_producto']; ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
        <h2><?php echo htmlspecialchars($producto['nombre']); ?></h2>
        <p><?php echo nl2br(htmlspecialchars($producto['descripcion'])); ?></p>
        <p><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 2); ?></p>
        <p><small><?php echo htmlspecialchars($producto['detalle_extra']); ?></small></p>
    </div>
</div>
<?php endforeach; ?>

<script>
function abrirModal(id){document.getElementById(id).style.display='flex';}
function cerrarModal(id){document.getElementById(id).style.display='none';}
window.onclick=function(e){document.querySelectorAll('.modal').forEach(m=>{if(e.target===m)m.style.display='none';});}
</script>
</body>
</html>
<?php $conn->close(); ?>
