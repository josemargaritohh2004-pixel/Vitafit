<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Clases | Vitafit</title>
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

        header{
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:28px 48px;
            background-color:var(--bg);
            border-bottom:1px solid rgba(255,255,255,0.05);
        }
        .logo{
            font-weight:900;
            font-size:20px;
        }
        .logo span{color:var(--accent);}
        nav ul{
            list-style:none;
            display:flex;
            gap:22px;
            margin:0;
            padding:0;
        }
        nav a{
            color:#d6d6d6;
            text-decoration:none;
            font-size:14px;
            transition:color 0.3s;
        }
        nav a:hover{color:var(--accent);}
        .botones-header{display:flex;align-items:center;gap:12px;}
        .bienvenida{font-size:14px;color:#fff;font-weight:500;margin-right:10px;}
        .btn-login,.btn-registro,.btn-cerrar{
            padding:10px 18px;border-radius:999px;font-weight:700;
            text-decoration:none;font-size:14px;transition:transform 0.3s,box-shadow 0.3s,background 0.3s;
        }
        .btn-login{background:transparent;color:var(--accent);border:1px solid var(--accent);}
        .btn-login:hover{background:rgba(255,216,0,0.1);transform:translateY(-2px);box-shadow:0 4px 10px rgba(255,216,0,0.2);}
        .btn-registro{background:var(--accent);color:#111;}
        .btn-registro:hover{transform:translateY(-2px);box-shadow:0 4px 10px rgba(255,216,0,0.4);}
        .btn-cerrar{background:#cc3333;color:#fff;}
        .btn-cerrar:hover{background:#e63939;transform:translateY(-2px);box-shadow:0 4px 10px rgba(204,51,51,0.4);}

        /* --- Hero Clases --- */
        .hero-clases{
            padding:100px 48px 60px;
            text-align:center;
            background-color:var(--bg);
            position:relative;
            overflow:hidden;
        }
        .hero-clases h1{
            font-size:52px;
            font-weight:900;
            color:var(--accent);
            margin-bottom:20px;
            font-style:italic;
        }
        .hero-clases p{
            color:#d6d6d6;
            font-size:16px;
            max-width:700px;
            margin:0 auto;
        }

        /* --- Tarjetas de Clases --- */
        .clases-section{
            padding:60px 48px;
            background-color:#0f1112;
        }
        .clases-section h2{
            font-size:28px;
            font-weight:800;
            color:#fff;
            margin-bottom:40px;
            text-align:left;
        }
        .tarjetas{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
            gap:24px;
            max-width:1200px;
            margin:0 auto;
        }
        .tarjeta{
            background:var(--card);
            padding:30px;
            border-radius:var(--radius);
            box-shadow:0 5px 15px rgba(0,0,0,0.4);
            transition:transform 0.3s,box-shadow 0.3s,background 0.3s,color 0.3s;
            position:relative;
            overflow:hidden;
        }
        .tarjeta:hover{
            transform:translateY(-6px);
            background:var(--accent);
            color:#111;
            box-shadow:0 10px 20px rgba(0,0,0,0.5),0 0 15px var(--accent);
        }
        .tarjeta:hover .icono{color:#111;}
        .tarjeta .icono{
            font-size:38px;
            color:var(--accent);
            margin-bottom:10px;
        }
        .tarjeta h3{
            font-size:20px;
            font-weight:800;
            margin-bottom:10px;
            color:#e9e9e9;
        }
        .tarjeta p{
            font-size:14px;
            color:var(--muted);
            line-height:1.4;
            margin-bottom:20px;
        }
        .tarjeta:hover h3, .tarjeta:hover p{color:#111;}
        .btn-bottom-right{
            position:absolute;
            bottom:20px;
            right:20px;
            background:#282828;
            color:var(--accent);
            border-radius:50%;
            width:32px;
            height:32px;
            display:flex;
            align-items:center;
            justify-content:center;
            text-decoration:none;
            font-size:16px;
        }
        .tarjeta:hover .btn-bottom-right{
            background:#111;
            color:var(--accent);
        }

        footer{
            padding:20px 48px;
            text-align:center;
            border-top:1px solid rgba(255,255,255,0.05);
            color:var(--muted);
            font-size:12px;
        }
        @media(max-width:768px){
            header{flex-direction:column;gap:15px;padding:18px 20px;}
            .hero-clases{padding:60px 20px;}
            .hero-clases h1{font-size:40px;}
            .clases-section{padding:40px 20px;}
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">Vita<span>fit</span></div>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="producto.php">Productos</a></li>
                <li><a href="mi_diario.php">Diario</a></li>
                <li><a href="progreso_fisico.php">Progreso</a></li>
            </ul>
        </nav>
        <div class="botones-header">
            <?php if (isset($_SESSION['usuario'])): ?>
                <span class="bienvenida">👋 <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                <a href="logout.php" class="btn-cerrar">Cerrar Sesión</a>
            <?php else: ?>
                <a href="iniciar_sesion.php" class="btn-login">Login</a>
                <a href="registrar_cuenta.php" class="btn-registro">Sign-up</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="hero-clases">
        <h1>Descubre Nuestras Clases</h1>
        <p>Explora las disciplinas que harán de tu entrenamiento una experiencia completa. Mejora tu fuerza, equilibrio, energía y bienestar con nuestras clases más populares.</p>
    </section>

    <section class="clases-section">
        <h2>Clases Destacadas</h2>
        <div class="tarjetas">
            <div class="tarjeta">
                <div class="icono">💃</div>
                <h3>Zumba</h3>
                <p>Combina música, baile y entrenamiento cardiovascular para quemar calorías mientras te diviertes.</p>
                <a href="zumba.php" class="btn-bottom-right">&#8594;</a>
            </div>

            <div class="tarjeta">
                <div class="icono">🧘‍♀️</div>
                <h3>Yoga</h3>
                <p>Encuentra equilibrio entre cuerpo y mente con posturas que mejoran tu flexibilidad y concentración.</p>
                <a href="yoga.php" class="btn-bottom-right">&#8594;</a>
            </div>

            <div class="tarjeta">
                <div class="icono">🏋️‍♂️</div>
                <h3>Fuerza</h3>
                <p>Desarrolla masa muscular y aumenta tu resistencia con entrenamientos de levantamiento y control.</p>
                <a href="fuerza.php" class="btn-bottom-right">&#8594;</a>
            </div>

            <div class="tarjeta">
                <div class="icono">🔥</div>
                <h3>CrossFit</h3>
                <p>Ejercicios de alta intensidad combinando fuerza, cardio y técnica para lograr resultados rápidos.</p>
                <a href="crossfit.php" class="btn-bottom-right">&#8594;</a>
            </div>

            <div class="tarjeta">
                <div class="icono">🏃‍♀️</div>
                <h3>Cardio</h3>
                <p>Mejora tu capacidad pulmonar y quema grasa con sesiones llenas de energía y ritmo constante.</p>
                <a href="cardio.php" class="btn-bottom-right">&#8594;</a>
            </div>

            <div class="tarjeta">
                <div class="icono">🤸‍♂️</div>
                <h3>Estiramiento</h3>
                <p>Previene lesiones y mejora la movilidad con rutinas de elongación para todo el cuerpo.</p>
                <a href="estiramiento.php" class="btn-bottom-right">&#8594;</a>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2025 Vitafit. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
