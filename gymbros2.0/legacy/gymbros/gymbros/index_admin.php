<?php
session_start();

// 1. Verificar si el usuario está logueado
// 2. Verificar si el rol es 'administrador'. Si no lo es, redirige al index.php
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: index.php"); 
    exit();
}

// Puedes usar $nombre_admin para el mensaje de bienvenida
$nombre_admin = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Panel de Administración | Vitafit</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    <style>
        :root{
            --bg:#0f1112;
            --panel:#151617;
            --muted:#a0a0a0;
            --accent:#ffd800;
            --card:#1a1b1c;
            --glass: rgba(255,255,255,0.04);
            --radius:18px;
            /* Colores para el panel de administración (Verde) */
            --admin-accent: #557f3fff; 
            --admin-card-border: rgba(85, 127, 63, 0.5);
            --admin-shadow: rgba(85, 127, 63, 0.4);
        }
        *{box-sizing:border-box;}
        body{
            margin:0;
            font-family: "Montserrat", sans-serif;
            background: linear-gradient(180deg,#0d0e0f 0%, #111213 100%);
            color:#e9e9e9;
            /* CLAVE: Espacio superior para el header fijo */
            padding-top: 84px; 
        }

/* ------------------------------------------- */
/* --- HEADER y NAV --- */
/* ------------------------------------------- */
        header{
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:28px 48px;
            gap:24px;
            background-color: var(--bg);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            /* CLAVE: Header fijo */
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            z-index: 100;
        }
        .logo{
            font-weight:900;
            font-size:20px;
            color:#e9e9e9;
            z-index: 10;
        }
        .logo span {
            color:var(--admin-accent); 
        }
        nav{
            display: block; 
            position: static; 
        }
        nav ul{
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 22px;
            align-items: center;
            z-index: 10;
        }
        nav a{
            color:#d6d6d6;
            text-decoration:none;
            font-size:14px;
            transition: color 0.3s;
        }
        nav a:hover{
            color:var(--accent); 
        }
        nav a.admin-link {
            color: var(--admin-accent);
            font-weight: 700;
            border-bottom: 2px solid var(--admin-accent);
        }

        /* Botón de Menú Hamburguesa (Oculto por defecto en desktop) */
        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--admin-accent);
            z-index: 20;
        }

        .botones-header{
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 10;
        }
        .bienvenida{
            font-size: 14px;
            color: #fff;
            font-weight: 500;
            white-space: nowrap; /* Evita que el texto de bienvenida se rompa */
        }

/* --- Botones --- */
        .btn-cerrar {
            padding: 10px 18px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
            background: var(--admin-accent); 
            color: #fff;
        }
        .btn-cerrar:hover {
            background: #71a07fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(85, 127, 63, 0.4);
        }

/* Botón Principal de Admin */
        .btn-principal {
            background: var(--admin-accent);
            color: #fff;
            padding: 12px 25px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin-top: 10px;
            transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
        }
        .btn-principal:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px var(--admin-shadow);
            background: #71a07fff;
        }

/* ------------------------------------------- */
/* --- HERO SECTION --- */
/* ------------------------------------------- */
        .hero{
            padding: 80px 48px;
            min-height: 500px;
            position: relative;
            overflow: hidden;
            background-color: var(--bg); 
            display: flex; 
            justify-content: center; 
        }
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: var(--bg); 
            z-index: 1; 
        }

        .hero-background img {
            position: absolute;
            left: 65%;
            top: 50%;
            transform: translate(-50%, -50%); 
            
            height: 100%; 
            width: auto;
            min-width: 20%; 
            object-fit: contain; 
            
            opacity: 1; 
            z-index: -1; 

            /* MASK-IMAGE */
            mask-image: radial-gradient(circle at 975% 50%, black 90%, transparent 100%);
            -webkit-mask-image: radial-gradient(circle at 975% 50%, black 90%, transparent 100%);
        }
      /* AJUSTE PARA BAJAR EL BRILLO */
.hero-background::before {
     /* Overlay oscuro para mejorar contraste */
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    /* CLAVE: Aumentado el valor alfa a 0.4 para más oscuridad */
    background-color: rgba(0, 0, 0, 0.4); 
    z-index: 0; 
}


        .hero-texto {
            position: relative;
            z-index: 10;
            max-width: 1200px; 
            width: 100%;
            display: flex; 
            align-items: flex-start; 
            justify-content: flex-start;
            gap: 40px; 
        }
        .hero-contenido { 
            flex: 1; 
            text-align: center; 
            max-width: 100%;
            padding-top: 30px; 
            margin: 0 auto; 
        }
        .hero-contenido h1{
            font-size: 56px; 
            line-height: 1.1;
            font-weight: 900;
            color: var(--admin-accent);
            margin: 0 0 20px 0;
        }
        .hero-contenido p{
            color: #d6d6d6;
            font-size: 18px;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

/* ------------------------------------------- */
/* --- FUNCIONES DE ADMIN SECTION --- */
/* ------------------------------------------- */
        .servicios{
            padding: 60px 48px;
            text-align: center;
        }
        .servicios h2{
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 40px;
            color: #fff;
        }
        .tarjetas{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .tarjeta{
            background: var(--card);
            padding: 30px;
            border-radius: var(--radius);
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.4);
            transition: transform 0.3s, box-shadow 0.3s, background 0.3s, color 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 250px; 
            color: #d6d6d6; 
        }
        .tarjeta:hover{
            transform: translateY(-5px);
            background: var(--admin-accent); 
            color: #fff;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5), 0 0 15px var(--admin-accent);
        }
        .tarjeta:hover h3, 
        .tarjeta:hover .icono,
        .tarjeta:hover p {
            color: #fff;
        }
        .tarjeta:hover .btn-secundario {
            background: #fff;
            color: var(--admin-accent);
        }

        .tarjeta .icono{
            font-size: 40px; 
            margin-bottom: 15px;
            color: var(--admin-accent); 
            transition: color 0.3s;
        }
        .tarjeta h3{
            font-size: 22px;
            font-weight: 800;
            color: var(--admin-accent);
            margin-top: 0;
            transition: color 0.3s;
        }
        .tarjeta p{
            font-size: 15px;
            color: #d6d6d6;
            margin-bottom: 25px;
            flex-grow: 1;
            transition: color 0.3s;
        }

        .btn-secundario{
            display: inline-block;
            background: var(--admin-accent); 
            color: #fff;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            border: none;
            padding: 10px 20px;
            border-radius: 999px;
            transition: background 0.3s, transform 0.3s, color 0.3s;
        }
        .btn-secundario:hover{
            background: #71a07fff;
            transform: translateY(-2px);
        }

/* --- Footer --- */
        footer{
            padding: 20px 48px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            color: var(--muted);
            font-size: 12px;
        }

/* ------------------------------------------- */
/* --- MEDIA QUERIES (RESPONSIVIDAD) --- */
/* ------------------------------------------- */

/* Para pantallas móviles (Menos de 768px) */
        @media (max-width: 768px) {

            /* CLAVE: Ajustamos el padding-top del body para compensar el header más pequeño */
            body {
                padding-top: 60px; 
            }
            
            /* Header base */
            header {
                padding: 15px 20px; 
                min-height: 60px;
                flex-direction: row; /* Volvemos a Fila para el logo y toggle */
                justify-content: space-between;
                gap: 10px;
            }
            
            /* Botón de Menú Hamburguesa (Hacerlo visible) */
            .menu-toggle {
                display: block; 
            }

            /* Ocultar elementos de navegación principales */
            nav {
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
                box-sizing: border-box; 
            }
            /* Menú activo (visible) */
            nav.active {
                display: block !important;
            }
            
            /* HACER LA LISTA VERTICAL EN MÓVIL */
            nav ul {
                flex-direction: column; 
                align-items: flex-start; 
                gap: 15px; 
            }
            nav a {
                font-size: 16px; 
            }

            /* Botones de Header (Mover los botones y ocultar el texto de bienvenida) */
            .botones-header {
                order: 3; /* Asegura que los botones estén bien posicionados */
                margin-left: auto;
                justify-content: flex-end;
                gap: 8px;
            }
            .bienvenida {
                display: none; /* Ocultamos el texto de bienvenida */
            }

            /* Hero Section */
            .hero {
                padding: 60px 20px;
                min-height: 350px;
            }
            .hero-contenido h1 {
                font-size: 36px;
            }
            .hero-contenido p {
                font-size: 16px;
            }
            /* Imagen de Fondo del Hero */
            .hero-background img {
                height: 80%; 
                min-width: 80%;
                left: 50%; 
                mask-image: radial-gradient(circle at 50% 50%, black 85%, transparent 100%); 
                -webkit-mask-image: radial-gradient(circle at 50% 50%, black 85%, transparent 100%);
            }
            .servicios {
                padding: 40px 20px;
            }
            .tarjetas {
                grid-template-columns: 1fr; /* Una columna en móvil */
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">Vitafit <span>Admin</span></div>
        
        <div class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </div>

        <nav id="mainNav">
            <ul>
                <li><a href="#" class="admin-link">Dashboard</a></li>
                <li><a href="admin-productos.php">Productos</a></li>
                <li><a href="admin-usuarios.php">Usuarios</a></li>
                <li><a href="admin-usuarios.php">Entrenadores</a></li>
            </ul>
        </nav>

        <div class="botones-header">
            <span class="bienvenida">👑 Admin: <?php echo htmlspecialchars($nombre_admin); ?></span>
            <a href="logout.php" class="btn-cerrar">Cerrar sesión</a>
        </div>
    </header>

    <section class="hero">
        <div class="hero-background">
             <img src="imagenes/gym6.png" alt="Persona entrenando en el gimnasio">
             </div>
        
        <div class="hero-texto">
            <div class="hero-contenido">
                <h1>Bienvenido, Administrador</h1>
                <p>Gestione el contenido, productos y usuarios de la plataforma Vitafit de forma eficiente.</p>
                <a href="#funciones-admin" class="btn-principal">Ver Funciones de Gestión</a>
            </div>
            </div>
    </section>

    <section class="servicios" id="funciones-admin">
        <h2>Funciones de Administración Central</h2>
        <div class="tarjetas">
            <div class="tarjeta" id="productos-admin">
                <div class="icono">📦</div>
                <h3>Administrar Productos</h3>
                <p>Añade nuevos artículos a la tienda, edita precios y gestiona el inventario de suplementos y ropa.</p>
                <a href="admin-productos.php" class="btn-secundario">Ir a Productos</a>
            </div>
            
            <div class="tarjeta" id="usuarios-admin">
                <div class="icono">👥</div>
                <h3>Administrar Usuarios</h3>
                <p>Consulta, edita, y elimina cuentas de usuarios. Gestiona roles y revisa la actividad de los miembros.</p>
                <a href="admin-usuarios.php" class="btn-secundario">Ir a Usuarios</a>
            </div>

            <div class="tarjeta">
                <div class="icono">📝</div>
                <h3>Gestionar Rutinas/Clases</h3>
                <p>Crea, actualiza y publica nuevos planes de entrenamiento y horarios de clases para los miembros.</p>
                <a href="admin_rutinas.php" class="btn-secundario">Ir a Contenido</a>
            </div>
            

            <div class="tarjeta">
                <div class="icono">🧑‍💻</div> <h3>Gestionar Entrenadores</h3>
                <p>Consulta a los Entrenadores que ayudan a las próximas promesas y asigna sus responsabilidades.</p>
                <a href="admin_entrenadores.php" class="btn-secundario">Ir a Entrenadores</a>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2025 Vitafit. Panel de Administración.</p>
    </footer>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Lógica del Menú Hamburguesa
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('active');
        });
    }
    // Opcional: Cerrar menú al hacer clic en un enlace (si está en modo móvil)
    mainNav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                mainNav.classList.remove('active');
            }
        });
    });
});
</script>
</body>
</html>