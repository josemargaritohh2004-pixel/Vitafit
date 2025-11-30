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
    <style>
        :root{
    --bg:#0f1112;
    --panel:#151617;
    --muted:#a0a0a0;
    --accent:#ffd800;
    --card:#1a1b1c;
    --glass: rgba(255,255,255,0.04);
    --radius:18px;
    /* Nuevos colores para el panel de administración */
    --admin-accent: #cc3333; /* Un rojo o naranja para distinguir la administración */
    --admin-card-border: rgba(204, 51, 51, 0.5);
    --admin-shadow: rgba(204, 51, 51, 0.4);
}
*{box-sizing:border-box;}
body{
    margin:0;
    font-family: "Montserrat", sans-serif;
    background: linear-gradient(180deg,#0d0e0f 0%, #111213 100%);
    color:#e9e9e9;
}

/* --- Header y Navbar --- */
header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:28px 48px;
    gap:24px;
    background-color: var(--bg);
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    position: relative; /* Agregado para consistencia */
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
nav a.admin-link {
    color: var(--admin-accent);
    font-weight: 700;
    border-bottom: 2px solid var(--admin-accent);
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
    color:var(--accent); /* Se mantiene el acento amarillo para enlaces hover */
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
    background: #e63939;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(204,51,51,0.4);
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
    background: #e63939;
}

/* --- Hero Section (Estructura de la página de usuario aplicada) --- */
.hero{
    padding: 80px 48px;
    min-height: 500px;
    position: relative;
    overflow: hidden;
    background-color: var(--bg); 
    display: flex; 
    justify-content: center; 
}
/* Contenedor para la imagen de fondo con el modelo y el efecto de foco */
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

/* IMAGEN DEL HERO CON VIÑETA (Copiado y ajustado del otro archivo) */
.hero-background img {
    position: absolute;
    /* CAMBIOS EN TAMAÑO Y POSICIÓN */
    left: 65%; /* Ajusta la posición para el "foco" visual */
    top: 50%;
    transform: translate(-50%, -50%); 
    
    height: 100%; 
    width: auto;
    min-width: 20%; 
    object-fit: contain; 
    
    opacity: 1; 
    z-index: -1; 

    /* ********* MASK-IMAGE AJUSTADO ********* */
    mask-image: radial-gradient(circle at 975% 50%, black 90%, transparent 100%);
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
/* Ajuste para que el texto de admin esté centrado en el hero */
.hero-contenido { 
    flex: 1; 
    text-align: center; 
    max-width: 100%; /* Ocupa todo el ancho disponible */
    padding-top: 30px; 
    margin: 0 auto; /* Centrar el contenido */
}
.hero-contenido h1{
    font-size: 56px; /* Más grande para el título principal */
    line-height: 1.1;
    font-weight: 900;
    color: var(--admin-accent);
    margin: 0 0 20px 0;
    font-style: normal; /* Removido italic */
}
.hero-contenido p{
    color: #d6d6d6;
    font-size: 18px;
    margin-bottom: 30px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

/* --- Funciones de Admin Section --- */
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
    background: **var(--card)**; /* INICIA OSCURA */
    padding: 30px;
    border-radius: var(--radius);
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.4);
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s, color 0.3s;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 250px; 
    color: #d6d6d6; /* Color de texto por defecto */
}
/* ********* CAMBIO CLAVE: Estilo de HOVER Rojo para TODAS las tarjetas ********* */
.tarjeta:hover{
    transform: translateY(-5px);
    background: **var(--admin-accent)**; /* Fondo ROJO */
    color: **#fff**; /* Texto BLANCO */
    /* Sombra de resplandor roja */
    box-shadow: 0 10px 20px rgba(0,0,0,0.5), 0 0 15px var(--admin-accent);
}
/* Aseguramos que los elementos internos también cambien de color en hover */
.tarjeta:hover h3, 
.tarjeta:hover .icono,
.tarjeta:hover p {
    color: **#fff**;
}
.tarjeta:hover .btn-secundario {
    background: **#fff**;
    color: **var(--admin-accent)**;
}
/* ******************************************************************************** */

/* ⚠️ Ajuste de la clase .especial para que INICIE OSCURA y use el hover global */
.tarjeta.especial{
    border: none; /* Elimina el borde rojo inicial */
    background: **var(--card)**; /* Vuelve al color oscuro por defecto */
    box-shadow: 0 5px 15px rgba(0,0,0,0.4); /* Sombra oscura normal */
}
/* Resetea los colores de texto e ícono de la tarjeta especial a los colores oscuros/rojos iniciales */
.tarjeta.especial h3, .tarjeta.especial .icono {
    color: **var(--admin-accent)**; 
}
.tarjeta.especial p {
    color: **#d6d6d6**;
}
/* Al hacer hover, .tarjeta.especial simplemente usará los estilos definidos en .tarjeta:hover */


.tarjeta .icono{
    font-size: 40px; 
    margin-bottom: 15px;
    color: var(--admin-accent); /* Asegura que el icono tenga el color de admin */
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
    background: #e63939;
    transform: translateY(-2px);
    /* El estilo de hover global de .tarjeta anulará esto si está dentro de la tarjeta */
}

/* --- Footer --- */
footer{
    padding: 20px 48px;
    text-align: center;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    color: var(--muted);
    font-size: 12px;
}

/* --- Media Queries --- */
@media (max-width: 992px) {
    .hero-texto {
        flex-direction: column;
        text-align: center;
        gap: 30px;
    }
    .hero-contenido {
        text-align: center;
        max-width: 100%;
    }
    /* Adaptación de la imagen de fondo en móvil */
    .hero-background img {
        height: 80%; 
        min-width: 80%;
        left: 50%; 
        /* Se usa una viñeta un poco más suave en móvil */
        mask-image: radial-gradient(circle at 50% 50%, black 85%, transparent 100%); 
        -webkit-mask-image: radial-gradient(circle at 50% 50%, black 85%, transparent 100%);
    }
    .servicios {
        padding: 40px 20px;
    }
}
@media (max-width: 768px) {
    header {
        flex-direction: column;
        padding: 18px 20px;
        gap: 15px;
    }
    nav ul {
        flex-wrap: wrap;
        justify-content: center;
    }
    .botones-header {
        justify-content: center;
        width: 100%;
    }
    .hero {
        padding: 60px 20px;
        min-height: auto;
    }
    .hero-contenido h1 {
        font-size: 36px;
    }
    .servicios {
        padding: 40px 20px;
    }
}
    </style>
</head>
<body>
    <header>
        <div class="logo">Vitafit <span>Admin</span></div>
        <nav>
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
                <div class="icono">📝</div>
                <h3>Gestionar Entrenadores</h3>
                <p>Consulta a los Entrenadores que ayudan a las proximas promesas.</p>
                <a href="admin_rutinas.php" class="btn-secundario">Ir a Contenido</a>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2025 Vitafit. Panel de Administración.</p>
    </footer>
</body>
</html>