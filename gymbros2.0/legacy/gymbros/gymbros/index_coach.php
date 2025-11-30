<?php
session_start();

// 1. Verificar si el usuario está logueado
// 2. Verificar si el rol es 'coach'. Si no lo es, redirige al index.php
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'coach') {
    header("Location: index.php"); 
    exit();
}

// Puedes usar $nombre_coach para el mensaje de bienvenida
$nombre_coach = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Panel del Coach | Vitafit</title>
    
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

            /* Colores del panel del Coach */
            --coach-accent: #00aaff; /* Azul principal */
            --coach-card-border: rgba(0, 170, 255, 0.4);
            --coach-shadow: rgba(0, 170, 255, 0.3);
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
        }
        .logo{
            font-weight:900;
            font-size:20px;
            color:#e9e9e9;
        }
        .logo span {
            color:var(--coach-accent);
        }
        nav a.admin-link {
            color: var(--coach-accent);
            font-weight: 700;
            border-bottom: 2px solid var(--coach-accent);
        }
        nav ul{
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 22px;
            align-items: center;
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
        .botones-header{
            display: flex;
            align-items: center;
            gap: 12px;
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
            background: var(--coach-accent);
            color: #fff;
        }
        .btn-cerrar:hover {
            background: #0088cc;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px var(--coach-shadow);
        }

        /* Botón principal */
        .btn-principal {
            background: var(--coach-accent);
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
            box-shadow: 0 6px 15px var(--coach-shadow);
            background: #0088cc;
        }

        /* --- Hero Section --- */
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
            object-fit: contain;
            opacity: 1;
            z-index: -1;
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
        .hero-contenido { 
            flex: 1;
            text-align: center;
            padding-top: 30px;
            margin: 0 auto;
        }
        .hero-contenido h1{
            font-size: 56px;
            line-height: 1.1;
            font-weight: 900;
            color: var(--coach-accent);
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

        /* --- Sección de Funciones --- */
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
            background: var(--coach-accent);
            color: #fff;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5), 0 0 15px var(--coach-accent);
        }
        .tarjeta:hover h3, 
        .tarjeta:hover .icono,
        .tarjeta:hover p {
            color: #fff;
        }
        .tarjeta:hover .btn-secundario {
            background: #fff;
            color: var(--coach-accent);
        }

        .tarjeta .icono{
            font-size: 40px;
            margin-bottom: 15px;
            color: var(--coach-accent);
        }
        .tarjeta h3{
            font-size: 22px;
            font-weight: 800;
            color: var(--coach-accent);
            margin-top: 0;
        }
        .tarjeta p{
            font-size: 15px;
            color: #d6d6d6;
            margin-bottom: 25px;
            flex-grow: 1;
        }

        .btn-secundario{
            display: inline-block;
            background: var(--coach-accent);
            color: #fff;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 999px;
            transition: background 0.3s, transform 0.3s, color 0.3s;
        }
        .btn-secundario:hover{
            background: #0088cc;
            transform: translateY(-2px);
        }

        footer{
            padding: 20px 48px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .hero-contenido h1 { font-size: 38px; }
        }



        /* --- ESTILOS HAMBURGUESA --- */
        
        /* El botón de hamburguesa, oculto por defecto */
        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--coach-accent);
            z-index: 110;
        }

        /* --- MEDIA QUERIES (Responsividad Móvil) --- */
        @media (max-width: 900px) {
            header {
                padding: 15px 20px;
                flex-wrap: wrap; 
            }

            /* Muestra el botón de menú */
            .menu-toggle {
                display: block; 
                order: 3; /* Posiciona el botón al final */
            }

            /* Oculta la navegación por defecto (Desktop) */
            nav {
                display: none; 
                width: 100%;
                order: 4; /* Lo coloca en una nueva fila */
            }
            
            /* Estilo cuando el menú está ACTIVO */
            nav.active {
                display: block; 
                position: absolute;
                top: 55px; /* Debajo del header */
                left: 0;
                background: var(--panel); 
                border-bottom: 1px solid var(--coach-accent);
                box-shadow: 0 5px 15px rgba(0,0,0,0.5);
                padding: 15px 0;
                z-index: 90;
            }
            
            nav.active ul {
                flex-direction: column;
                align-items: flex-start;
            }

            nav.active ul li {
                width: 100%;
                text-align: left;
                padding: 5px 20px;
            }
            
            /* Ajustes menores de la vista */
            .botones-header {
                order: 2;
                margin-left: auto;
                justify-content: flex-end;
            }
            .hero-contenido {
                 /* Centra el texto en móvil */
                text-align: center !important; 
                margin: 0 auto;
            }
            .tarjetas {
                /* Hace que las tarjetas se apilen */
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
    <div class="logo">Vitafit <span>Coach</span></div>
    
    <div class="botones-header">
        <span class="bienvenida">🏋️‍♂️ Coach: <?php echo htmlspecialchars($nombre_coach); ?></span>
        <a href="logout.php" class="btn-cerrar">Cerrar sesión</a>
    </div>

    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>

    <nav id="navLinks">
        <ul>
            <li><a href="#" class="admin-link">Panel</a></li>
            <li><a href="coach_atletas.php">Atletas</a></li> <li><a href="coach_asesorias.php">Asesorías</a></li>
            <li><a href="coach_rutinas.php">Rutinas</a></li>
            <li><a href="coach_progreso.php">Progreso</a></li>
        </ul>
    </nav>
</header>

    <section class="hero">
        <div class="hero-background">
            <img src="imagenes/gym6.png" alt="Entrenador motivando en el gimnasio">
        </div>
        <div class="hero-texto">
            <div class="hero-contenido">
                <h1>Bienvenido, Coach</h1>
                <p>Organiza las rutinas, asesorías y el progreso de tus atletas desde un solo lugar.</p>
                <a href="#funciones-coach" class="btn-principal">Ver Herramientas de Entrenamiento</a>
            </div>
        </div>
    </section>

    <section class="servicios" id="funciones-coach">
        <h2>Herramientas del Entrenador</h2>
        <div class="tarjetas">
            <div class="tarjeta">
                <div class="icono">💬</div>
                <h3>Asesorías Personalizadas</h3>
                <p>Gestiona sesiones uno a uno con tus atletas y haz seguimiento a su desempeño.</p>
                <a href="usuarios_pagados.php" class="btn-secundario">Ir a Asesorías</a>
            </div>

            <div class="tarjeta">
                <div class="icono">📝</div>
                <h3>Rutinas de Entrenamiento</h3>
                <p>Crea y administra rutinas adaptadas a cada alumno según sus metas y nivel físico.</p>
                <a href="coach_rutinas.php" class="btn-secundario">Ir a Rutinas</a>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2025 Vitafit. Panel del Coach.</p>
    </footer>
    <script>
        document.getElementById('menuToggle').addEventListener('click', function() {
            var nav = document.getElementById('navLinks');
            var icon = this.querySelector('i');
            
            nav.classList.toggle('active');

            // Cambia el icono de hamburguesa a cerrar (X) y viceversa
            if (nav.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    </script>
</body>
</html>
</body>
</html>
