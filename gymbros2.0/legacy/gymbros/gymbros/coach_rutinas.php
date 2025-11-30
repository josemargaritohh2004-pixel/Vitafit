<?php
session_start();

// Verificar sesión y rol
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'coach') {
    header("Location: index.php");
    exit();
}

$nombre_coach = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rutinas | Vitafit Coach</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --bg:#0f1112;
            --panel:#151617;
            --muted:#a0a0a0;
            --accent:#00aaff; /* Azul principal */
            --card:#1a1b1c;
            --glass: rgba(255,255,255,0.04);
            --radius:18px;
            --shadow: rgba(0,170,255,0.4);
        }
        *{box-sizing:border-box;}
        body{
            margin:0;
            font-family:"Montserrat",sans-serif;
            background: linear-gradient(180deg,#0d0e0f 0%, #111213 100%);
            color:#e9e9e9;
        }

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
            transition:color 0.3s;
        }
        nav a:hover{color:var(--accent);}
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
            background:#0090e0;
            transform:translateY(-2px);
            box-shadow:0 4px 10px var(--shadow);
        }

        /* Sección Clases */
        .clases-section {
            padding: 60px 48px;
            text-align: center;
        }
        .clases-section h2 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 40px;
            color: var(--accent);
        }
        .tarjetas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .tarjeta {
            background: var(--card);
            padding: 30px;
            border-radius: var(--radius);
            text-align: center;
            transition: transform 0.3s, background 0.3s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.4);
        }
        .tarjeta:hover {
            transform: translateY(-5px);
            background: var(--accent);
            color: #fff;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5), 0 0 15px var(--accent);
        }
        .icono {
            font-size: 40px;
            margin-bottom: 15px;
            color: var(--accent);
        }
        .tarjeta h3 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 10px;
            color: var(--accent);
        }
        .tarjeta p {
            color: #d6d6d6;
            font-size: 15px;
            margin-bottom: 25px;
        }
        .tarjeta:hover .icono, 
        .tarjeta:hover h3, 
        .tarjeta:hover p {
            color: #fff;
        }

        .btn-asignar {
            display: inline-block;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            border-radius: 999px;
            padding: 10px 20px;
            transition: background 0.3s, transform 0.3s;
        }
        .btn-asignar:hover {
            background: #0090e0;
            transform: translateY(-2px);
        }

        footer{
            padding:20px 48px;
            text-align:center;
            color:var(--muted);
            border-top:1px solid rgba(255,255,255,0.05);
            font-size:12px;
        }


        /* Botón de Hamburguesa (NUEVO) */
        .menu-toggle {
            display: none; /* Oculto por defecto en desktop */
            font-size: 24px;
            cursor: pointer;
            color: var(--accent);
            z-index: 110;
        }

        /* --- MEDIA QUERIES (Implementación del Menú Hamburguesa y Responsividad) --- */
        @media (max-width: 900px) {
            header {
                padding: 15px 20px;
                flex-wrap: wrap; 
            }

            /* Muestra el botón de menú */
            .menu-toggle {
                display: block; 
                order: 3; 
            }

            /* Oculta la navegación por defecto (Desktop) */
            nav {
                display: none; 
                width: 100%;
                order: 4; 
            }
            
            /* Estilo cuando el menú está ACTIVO */
            nav.active {
                display: block; 
                position: absolute;
                top: 55px; /* Debajo del header */
                left: 0;
                background: var(--panel); 
                border-bottom: 1px solid var(--accent);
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
            
            /* Ajustes de flujo del header */
            .botones-header {
                order: 2;
                margin-left: auto;
                justify-content: flex-end;
            }
            
            /* Contenido principal en móvil */
            .clases-section {
                padding: 30px 20px;
            }
            .clases-section h2 {
                font-size: 28px;
                margin-bottom: 30px;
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
        <span class="bienvenida">🏋️ Coach: <?php echo htmlspecialchars($nombre_coach); ?></span>
        <a href="logout.php" class="btn-cerrar">Cerrar sesión</a>
    </div>

    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>

    <nav id="navLinks">
        <ul>
            <li><a href="index_coach.php">Panel</a></li>
            <li><a href="coach_atletas.php">Atletas</a></li> 
            <li><a href="coach_asesorias.php">Asesorías</a></li>
            <li><a href="coach_rutinas.php" class="active-link">Rutinas</a></li>
            <li><a href="coach_progreso.php">Progreso</a></li>
        </ul>
    </nav>
</header>

<section class="clases-section">
    <h2>Clases Destacadas</h2>
    <div class="tarjetas">
        <div class="tarjeta">
            <div class="icono">💃</div>
            <h3>Zumba</h3>
            <p>Combina música, baile y entrenamiento cardiovascular para quemar calorías mientras te diviertes.</p>
            <a href="asignar_zumba.php" class="btn-asignar">Asignar Rutina</a>
        </div>

        <div class="tarjeta">
            <div class="icono">🧘‍♀️</div>
            <h3>Yoga</h3>
            <p>Encuentra equilibrio entre cuerpo y mente con posturas que mejoran tu flexibilidad y concentración.</p>
            <a href="asignar_yoga.php" class="btn-asignar">Asignar Rutina</a>
        </div>

        <div class="tarjeta">
            <div class="icono">🏋️‍♂️</div>
            <h3>Fuerza</h3>
            <p>Desarrolla masa muscular y aumenta tu resistencia con entrenamientos de levantamiento y control.</p>
            <a href="asignar_fuerza.php" class="btn-asignar">Asignar Rutina</a>
        </div>

        <div class="tarjeta">
            <div class="icono">🔥</div>
            <h3>CrossFit</h3>
            <p>Ejercicios de alta intensidad combinando fuerza, cardio y técnica para lograr resultados rápidos.</p>
            <a href="asignar_crossfit.php" class="btn-asignar">Asignar Rutina</a>
        </div>

        <div class="tarjeta">
            <div class="icono">🏃‍♀️</div>
            <h3>Cardio</h3>
            <p>Mejora tu capacidad pulmonar y quema grasa con sesiones llenas de energía y ritmo constante.</p>
            <a href="asignar_cardio.php" class="btn-asignar">Asignar Rutina</a>
        </div>

        <div class="tarjeta">
            <div class="icono">🤸‍♂️</div>
            <h3>Estiramiento</h3>
            <p>Previene lesiones y mejora la movilidad con rutinas de elongación para todo el cuerpo.</p>
            <a href="asignar_estiramiento.php" class="btn-asignar">Asignar Rutina</a>
        </div>
    </div>
</section>

<footer>
    <p>© 2025 Vitafit Coach. Panel de Rutinas.</p>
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
