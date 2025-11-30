<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Vitafit | Tu Cuerpo, Tu Meta</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
/* ------------------------------------------- */
/* --- VARIABLES Y ESTILOS BASE --- */
/* ------------------------------------------- */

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
    font-family: "Montserrat", sans-serif;
    background: linear-gradient(180deg,#0d0e0f 0%, #111213 100%);
    color:#e9e9e9;
    /* CLAVE REFORZADA: Agregamos un margen superior para el header fijo (desktop) */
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
    /* CLAVE: Header fijo y z-index alto */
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
    color:var(--accent);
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

/* Botón de Menú Hamburguesa (Oculto por defecto) */
.menu-toggle {
    display: none;
    font-size: 24px;
    cursor: pointer;
    color: var(--accent);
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
    margin-right: 10px; 
    white-space: nowrap; 
}

/* ------------------------------------------- */
/* --- BOTONES --- */
/* ------------------------------------------- */
.btn-login, .btn-registro, .btn-principal, .btn-cerrar {
    padding: 10px 18px;
    border-radius: 999px;
    font-weight: 700;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
}
.btn-login{
    background: transparent;
    color: var(--accent);
    border: 1px solid var(--accent);
}
.btn-login:hover{
    background: rgba(255,216,0,0.1);
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(255,216,0,0.2);
}
.btn-registro, .btn-principal{
    background:var(--accent);
    color:#111;
}
.btn-registro:hover, .btn-principal:hover{
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(255,216,0,0.4);
    background: #ffde33;
}
.btn-cerrar {
    background: #cc3333;
    color: #fff;
    padding: 10px 18px; 
}
.btn-cerrar:hover {
    background: #e63939;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(204,51,51,0.4);
}


/* Estilo para el icono de búsqueda */
.btn-icon-search {
    color: #fff;
    font-size: 18px;
    text-decoration: none;
    padding: 10px;
    transition: color 0.3s;
}
.btn-icon-search:hover {
    color: var(--accent);
}


/* Estilos para los botones dentro de la alerta Premium */
.premium-buttons {
    margin-top: 15px;
    display: flex;
    justify-content: center;
    gap: 15px;
}
.premium-btn {
    padding: 8px 16px;
    border: none;
    cursor: pointer;
    border-radius: 6px;
    font-weight: bold;
}
#premium-cancel {
    background: #1f1f1f;
    color: #fff;
}
#premium-cancel:hover {
    background: #000;
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(0,0,0,0.35);
}
#premium-continue {
    background: #fff;
    color: #ff3c3c;
    border: 2px solid #ff3c3c;
}
#premium-continue:hover {
    background: #ff3c3c;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(255,60,60,0.4);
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
    left: 65%; /* Posición para Desktop */
    top: 50%;
    transform: translate(-50%, -50%); 
    
    height: 100%; 
    width: auto;
    min-width: 20%; 
    object-fit: contain; 
    
    opacity: 1; 
    z-index: -1; 

    /* Máscara de foco a la derecha para Desktop */
    mask-image: radial-gradient(circle at 975% 50%, black 90%, transparent 100%);
    -webkit-mask-image: radial-gradient(circle at 975% 50%, black 90%, transparent 100%);
}
/* Overlay para oscurecer la imagen en móvil */
.hero-background::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: none; /* Por defecto, no hay overlay en desktop */
    z-index: 0; /* Por encima de la imagen, debajo del texto */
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
    text-align: left; 
    max-width: 600px;
    padding-top: 30px; 
}
.hero-contenido h1{
    font-size: 56px; 
    line-height: 1.1;
    font-weight: 900;
    color: var(--accent);
    margin: 0 0 20px 0;
    font-style: italic; 
}
.hero-contenido p{
    color: #d6d6d6;
    font-size: 16px;
    margin-bottom: 30px;
    max-width: 450px;
}
.hero-features {
    display: flex;
    flex-direction: row; 
    gap: 40px; 
    margin-top: 40px;
    margin-bottom: 40px; 
}
.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #e9e9e9;
}
.feature-item .icon {
    color: var(--accent);
    font-size: 18px;
    margin-right: 5px;
}

/* Callout (Contenedor para el flotante en Desktop) */
.hero-callout-wrapper {
    position: absolute; 
    right: 60px; 
    bottom: 40px;
    z-index: 15;
}

/* El cuadro interior (Negro con texto claro) */
.hero-callout {
     background-color: var(--accent); 
    color: #111; 
    padding: 15px 25px;
    border-radius: var(--radius);
    text-align: center;
    font-weight: 700;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    min-width: 180px;
    transition: transform 0.3s, background-color 0.3s, color 0.3s;
    cursor: pointer;
}
.hero-callout:hover {
    transform: translateY(-3px);
    background-color: var(--accent); 
    color: #111; 
}
/* Asegurar que el icono también cambie de color en hover */
.hero-callout:hover .icon {
    color: #111;
}

.hero-callout p {
    font-size: 16px;
    margin: 0;
    font-weight: 900;
    color: inherit; 
}
.hero-callout span {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: inherit; 
}
.hero-callout .icon {
    font-size: 24px;
    margin-bottom: 5px;
    line-height: 1;
    color: var(--accent); 
    transition: color 0.3s;
}

/* Estilos de la alerta bloqueada (Roja) */
.hero-callout.alert {
    background-color: #ff3c3c !important; 
    color: #fff !important; 
    position: absolute; 
    right: 60px; 
    bottom: 40px;
    transform: none; 
}
.hero-callout.alert:hover {
    transform: none;
    background-color: #e63939 !important; 
    color: #fff !important;
}
.hero-callout.alert .icon {
    color: #fff !important; 
}


/* ------------------------------------------- */
/* --- SERVICIOS Y TARJETAS --- */
/* ------------------------------------------- */
.servicios{
    padding: 60px 48px;
    text-align: left;
    background-color: #0f1112; 
}
.servicios-header {
    max-width: 1200px;
    margin: 0 auto 30px auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.servicios-header h2{
    font-size: 28px;
    font-weight: 800;
    margin: 0;
    color: #fff;
}
.tarjetas{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
    gap: 20px; 
    max-width: 1200px;
    margin: 0 auto;
}
/* Estilos de Tarjetas (Unificados) - Se mantienen sin cambios */
.tarjeta, .tarjeta.rutina-premium {
    background: var(--card);
    color: #e9e9e9;
    border-radius: var(--radius);
    padding: 25px; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.4);
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s, color 0.3s;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 200px; 
    position: relative;
}
.tarjeta:hover, .tarjeta.rutina-premium:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.5), 0 0 15px var(--accent);
    background: var(--accent); 
    color: #111; 
}
.tarjeta:hover h3, 
.tarjeta:hover p,
.tarjeta:hover .icono,
.tarjeta.rutina-premium:hover h3,
.tarjeta.rutina-premium:hover p,
.tarjeta.rutina-premium:hover .icono {
    color: #111;
}
.tarjeta .icono, .tarjeta.rutina-premium .icono {
    font-size: 30px; 
    margin-bottom: 10px;
    color: var(--accent); 
    line-height: 1;
    transition: color 0.3s;
}
.tarjeta h3, .tarjeta.rutina-premium h3 {
    font-size: 18px;
    font-weight: 800;
    color: #e9e9e9; 
    margin-top: 0;
    transition: color 0.3s;
}
.tarjeta p, .tarjeta.rutina-premium p {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 25px;
    flex-grow: 1;
    line-height: 1.4;
    transition: color 0.3s;
}
.tarjeta .btn-bottom-right, .tarjeta.rutina-premium .btn-bottom-right {
    position: absolute;
    bottom: 20px;
    right: 20px;
    background: #282828;
    color: var(--accent);
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 16px;
    text-decoration: none;
    transition: background 0.3s, color 0.3s;
}


/* ------------------------------------------- */
/* --- FOOTER --- */
/* ------------------------------------------- */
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

/* Para pantallas medianas y pequeñas (Tablets y móviles grandes) */
@media (max-width: 992px) {
    
    /* Hero Section */
         
    
    
    .hero {
        padding: 60px 20px;
        min-height: 400px;
    }
    .hero-texto {
        flex-direction: column; 
        text-align: center;
        align-items: center; 
        gap: 30px;
    }
    .hero-contenido {
        text-align: center; 
        max-width: 100%;
        padding-top: 0;
    }
    .hero-contenido p {
        max-width: 80%; 
        margin-left: auto;
        margin-right: auto;
    }

    /* Imagen de Fondo del Hero */
    .hero-background img {
        height: 80%; 
        min-width: 80%;
        left: 50%; 
        mask-image: radial-gradient(circle at 50% 50%, black 90%, transparent 100%); 
        -webkit-mask-image: radial-gradient(circle at 50% 50%, black 90%, transparent 100%);
    }
    /* Overlay para móvil */
    .hero-background::before {
        content: ''; 
        background-image: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 100%, transparent 100%);
    }

    /* Features (se apilan y centran) */
    .hero-features {
        align-items: center; 
    }

    /* CLAVE PARA EL CALLOUT EN MÓVIL (≤ 992px) */
    .hero-callout-wrapper {
        position: static; 
        right: auto; 
        bottom: auto;
        margin: 30px auto 0 auto; 
        width: 80%; 
        max-width: 300px;
    }
    .hero-callout-wrapper a {
        display: block; 
    }
    .hero-callout.alert {
        position: static; 
        margin: 0 auto;
        width: 100%;
    }

    /* Servicios */
    .servicios {
        padding: 40px 20px;
    }
    .servicios-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start; 
    }
}
/* Para pantallas móviles (Menos de 768px) */
@media (max-width: 768px) {
    
    /* CLAVE 1: Ajustamos el padding-top del body para compensar el header más pequeño */
    body {
        padding-top: 60px; 
    }
    
    /* CLAVE 2: Asegurar que el HEADER base se muestre correctamente */
    header {
        padding: 15px 20px;
        min-height: 60px; /* Forzamos una altura mínima */
        display: flex; /* Aseguramos que es un flex container */
        align-items: center; /* Centramos verticalmente */
    }

    /* Botón de Hamburguesa */
    .menu-toggle {
        display: block; /* Debe ser visible */
        order: 1; 
        margin-right: 10px; 
    }
    
    /* Botones de Login/Registro */
    .botones-header {
        display: flex; /* Aseguramos que es un flex container */
        order: 2; 
        gap: 8px;
        margin-left: auto; 
        justify-content: flex-end;
        width: auto; 
    }
    
    /* Ocultar texto de bienvenida en móvil si no cabe */
    .bienvenida {
        display: none;
    }

    /* Navegación (Menú Desplegable) */
    nav {
        display: none;
        width: 100%; 
        position: absolute;
        top: 58px; 
        left: 0;
        background: var(--panel); 
        border-radius: 0 0 var(--radius) var(--radius); 
        padding: 15px 20px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        z-index: 99;
        box-sizing: border-box; 
    }
    nav.active {
        display: block !important;
    }
    
    /* Lista de Navegación */
    nav ul {
        flex-direction: column; 
        align-items: flex-start; 
        gap: 15px; 
    }
    nav a {
        font-size: 16px; 
    }
    
    /* Hero Section (Ajuste de tipografía) */
    .hero {
        min-height: 300px;
        padding: 30px 20px; 
    }
    .hero-contenido h1 {
        font-size: 32px; 
    }
    .hero-contenido p {
        font-size: 14px; 
    }
    .hero-features {
        align-items: flex-start; 
        margin: 20px 0 0 0;
    }
    
    /* Servicios (Misión/Visión) */
    .servicios {
        padding: 30px 20px;
    }
    .tarjetas {
        grid-template-columns: 1fr; 
    }
}

          /* --- Estilos Chatbot (AÑADIR) --- */
#chatbot-container {
    position: fixed;
    bottom: 80px; /* Sobre el botón de abrir chat */
    right: 20px;
    width: 350px;
    height: 450px;
    background: var(--panel);
    border-radius: var(--radius);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
    display: none; /* Oculto por defecto */
    flex-direction: column;
    overflow: hidden;
    z-index: 1000;
}

#chat-header {
    background: var(--accent); /* Tu color azul */
    color: white;
    padding: 10px 15px;
    font-weight: 700;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

#chat-box {
    flex-grow: 1;
    padding: 15px;
    overflow-y: auto;
    background: var(--bg);
}

#chat-input-area {
    display: flex;
    padding: 10px;
    border-top: 1px solid var(--card);
}

#chat-input {
    flex-grow: 1;
    padding: 10px;
    border: 1px solid var(--card);
    border-radius: 5px;
    background: var(--card);
    color: white;
    outline: none;
    margin-right: 5px;
}

#send-btn {
    background: var(--accent);
    color: white;
    border: none;
    border-radius: 5px;
    padding: 10px 15px;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.3s;
}

#send-btn:hover {
    background: #0090e0;
}

/* Mensajes */
.chat-message {
    margin-bottom: 10px;
    padding: 8px 12px;
    border-radius: 15px;
    max-width: 80%;
    word-wrap: break-word;
}
.user-message {
    background: #284458; /* Azul oscuro */
    color: white;
    margin-left: auto;
    text-align: right;
}
.gemini-message {
    background: var(--card);
    color: #e9e9e9;
    text-align: left;
}

/* Botón flotante para abrir el chat */
.chat-toggle-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--accent);
    color: white;
    border: none;
    cursor: pointer;
    font-size: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
    z-index: 1000;
}

@media (max-width: 500px) {
    #chatbot-container {
        width: 90%;
        right: 5%;
        height: 80%;
        bottom: 10px;
    }
}


    </style>
</head>
<body>
    <header>
        <div class="logo">Vita<span>fit</span></div>
        
        <div class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </div>

        <nav id="mainNav">
            <ul>
                <li><a href="#">Mercado</a></li>
                <li><a href="#">Reporte</a></li>
                <li><a href="#">Aplicación</a></li>
                <li><a href="producto.php">Productos</a></li>
                <li><a href="#mision">Misión</a></li>
                <li><a href="#vision">Visión</a></li>
            </ul>
        </nav>

        <div class="botones-header">
            <a href="#" class="btn-icon-search">&#128269;</a> 
            <?php if (isset($_SESSION['usuario'])): ?>
    <span class="bienvenida">
        📝 Plan: 
        <?php 
            echo isset($_SESSION['plan']) && !empty($_SESSION['plan']) 
                ? htmlspecialchars($_SESSION['plan']) 
                : "Sin plan";
        ?>
    </span>
    <span class="bienvenida">
        👋 Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>
    </span>
    <a href="logout.php" class="btn-cerrar">Cerrar Sesión</a> 
<?php else: ?>
                <a href="iniciar_sesion.php" class="btn-login">Login</a>
                <a href="registrar_cuenta.php" class="btn-registro">Sign-up</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="hero">
        <div class="hero-background">
             <img src="imagenes/gym6.png" alt="Persona entrenando en el gimnasio">
        </div>

        <div class="hero-texto">
            <div class="hero-contenido">
                <h1>Mejora tu<br>Cuerpo y tu<br>Mente con Vitafit</h1>
                <p>Potencia tu entrenamiento con planes de fitness, asesoramiento nutricional y el apoyo de nuestra comunidad experta.</p>
                
                <div class="hero-features">
                    <div class="feature-item">
                        <span class="icon">&#9888;</span> Rutinas de Clase y Enfoque
                    </div>
                    <div class="feature-item">
                        <span class="icon">&#9995;</span> Servicio de Contratación Personalizada
                    </div>
                </div>

                <div class="hero-callout-wrapper">
                    <?php 
                    // Caso 1: Usuario NO logueado → mostrar botón que lleva a iniciar sesión
                    if (!isset($_SESSION['usuario'])): ?>
                    
                        <a href="iniciar_sesion.php" class="hero-callout-btn" style="text-decoration: none;">
                            <div class="hero-callout">
                                <div class="icon">&#9974;</div>
                                <p>Nuevo Plan Premium</p>
                                <span>Clase de Rutina Completa</span>
                            </div>
                        </a>

                    <?php 
                    // Caso 2: Usuario logueado PERO sin haber pagado → mostrar alerta roja
                    elseif (isset($_SESSION['pago']) && $_SESSION['pago'] == 0): ?>

                        <div class="hero-callout" id="btnPremiumBloqueado">
                            <div class="icon">&#9974;</div>
                            <p>Nuevo Plan Premium</p>
                            <span>Clase de Rutina Completa</span>
                        </div>

                        <div id="premium-alert" class="hero-callout alert" 
                            style="display:none;">
                            <div class="icon">⚠️</div>
                            <p>Primero debes pagar el plan premium</p>
                            <span>Acceso restringido</span>

                            <div class="premium-buttons">
                                <button id="premium-cancel" class="premium-btn">Cancelar</button>
                                <button id="premium-continue" class="premium-btn">Continuar</button>
                            </div>
                        </div>

                    <?php 
                    // Caso 3: Usuario logueado Y con pago → NO mostrar nada (plan desbloqueado)
                    elseif (isset($_SESSION['pago']) && $_SESSION['pago'] == 1): ?>

                        <?php endif; ?>
                </div>
                </div>
        </div>

    </section>

    <section class="servicios">
    <div class="servicios-header">
        <h2>VitalFit's Servicios</h2>
        <a href="#" class="btn-registro" style="padding: 12px 25px; margin-top: 5px;">Aplicar Ahora</a>
    </div>

    <div class="tarjetas">
        <div class="tarjeta">
            <div class="icono">💪</div>
            <h3>Clases</h3>
            <p>Participa en distintas clases dinámicas que tenemos para ti, de fuerza, de zumba, yoga y crossfit adaptadas a todos los niveles.</p>
            <a href="clases.php" class="btn-bottom-right">&#8594;</a>
        </div>
        <div class="tarjeta">
            <div class="icono">🥗</div>
            <h3>Nutrición</h3>
            <p>Recibe asesoramiento nutricional para potenciar tus resultados y bienestar general.</p>
            <a href="#" class="btn-bottom-right">&#8594;</a>
        </div>
        <div class="tarjeta">
            <div class="icono">📋</div>
            <h3>Productos</h3>
            <p>Equípate con ropa deportiva, suplementos y accesorios de la mejor calidad.</p>
            <a href="producto.php" class="btn-bottom-right">&#8594;</a>
        </div>
        <div class="tarjeta">
            <div class="icono">📔</div>
            <h3>Diario</h3>
            <p>Registra tu progreso diario, gana puntos por tus logros y desbloquea recompensas exclusivas.</p>
            <a href="mi_diario.php" class="btn-bottom-right">&#8594;</a>
        </div>
        <div class="tarjeta">
            <div class="icono">🤸‍♂️</div>
            <h3>Progreso</h3>
            <p>Registra tu progreso fisico, compara tus resultados con los de hace un mes.</p>
            <a href="progreso_fisico.php" class="btn-bottom-right">&#8594;</a>
        </div>
        <div class="tarjeta">
            <div class="icono">💬</div>
            <h3>Foro</h3>
            <p>Únete a la comunidad, comparte tus experiencias, resuelve dudas y motívate con otros usuarios.</p>
            <a href="foro.php" class="btn-bottom-right">&#8594;</a>
        </div>

        <?php if (isset($_SESSION['pago']) && $_SESSION['pago'] == 1): ?>
            <div class="tarjeta rutina-premium">
                <div class="icono">🔥</div>
                <h3>Rutinas Personalizadas</h3>
                <p>Acceso completo desbloqueado. Obtén tus rutinas personalizadas según tus objetivos.</p>
                <a href="rutina_asignada.php" class="btn-bottom-right">&#8594;</a>
            </div>
        <?php endif; ?>


    </div>
</section>

    <section id="mision" class="servicios">
        <div class="servicios-header">
            <h2>Misión</h2>
        </div>
        <div class="tarjetas">
            <div class="tarjeta" style="min-height: auto;"> 
                <h3>Salud integral, resultados reales</h3>
                <p>En VitalFit impulsamos el bienestar mediante entrenamiento inteligente, nutrición práctica y acompañamiento profesional, creando hábitos sostenibles que mejoran cuerpo y mente.</p>
            </div>
            <div class="tarjeta" style="min-height: auto;">
                <h3>Experiencia moderna</h3>
                <p>Unimos tecnología, coaches certificados y una comunidad activa para ofrecer planes personalizados y medibles, con un enfoque deportivo, seguro y motivador.</p>
            </div>
        </div>
    </section>

    <section id="vision" class="servicios">
        <div class="servicios-header">
            <h2>Visión</h2>
        </div>
        <div class="tarjetas">
            <div class="tarjeta" style="min-height: auto;">
                <h3>Liderar el fitness consciente</h3>
                <p>Ser la plataforma de referencia en salud integral en Latinoamérica, combinando ciencia, datos y empatía para transformar la forma en que nos cuidamos.</p>
            </div>
            <div class="tarjeta" style="min-height: auto;">
                <h3>Impacto sostenible</h3>
                <p>Inspirar una cultura de movimiento y equilibrio que trascienda el gimnasio, elevando el bienestar de nuestras comunidades a largo plazo.</p>
            </div>
        </div>
    </section>


    <footer>
        <p>© 2025 Vitafit. Todos los derechos reservados.</p>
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


    // Lógica de la Alerta Premium
    const premiumBtn = document.getElementById("btnPremiumBloqueado");
    const restrictedBox = document.getElementById("premium-alert");

    const btnCancel = document.getElementById("premium-cancel");
    const btnContinue = document.getElementById("premium-continue");

    if (premiumBtn && restrictedBox) {

        premiumBtn.addEventListener("click", function(event) {
            event.preventDefault();
            // Ocultar solo el botón normal y mostrar la alerta
            premiumBtn.style.display = "none";
            restrictedBox.style.display = "block";
        });
    }

    if (btnCancel) {
        btnCancel.addEventListener("click", function() {
            // Mostrar el botón normal de nuevo y ocultar la alerta
            premiumBtn.style.display = "block";
            restrictedBox.style.display = "none";
        });
    }

    if (btnContinue) {
        btnContinue.addEventListener("click", function() {
            // Acción para continuar: Redirigir a la página de planes.
            window.location.href = "planes.php"; 
        });
    }

});
</script>



<div id="chatbot-container">
    <div id="chat-header">
        Chatbot 🤖 (Soporte AI)
        <span id="close-chat" style="cursor: pointer;">&times;</span>
    </div>
    <div id="chat-box">
        </div>
    <div id="chat-input-area">
        <input type="text" id="chat-input" placeholder="Escribe tu mensaje...">
        <button id="send-btn">Enviar</button>
    </div>
</div>

<button id="open-chat-btn" class="chat-toggle-btn">
    <i class="fas fa-comment-dots"></i>
</button> 







<script>
const CHATBOT_API_URL = 'https://9ccb6818-a7ac-4b16-ab61-9518a01a539d-00-1fxpdc6jvdj57.kirk.replit.dev:3000/chat';
   const chatContainer = document.getElementById('chatbot-container');
    const openChatBtn = document.getElementById('open-chat-btn');
    const closeChatBtn = document.getElementById('close-chat');
    const chatBox = document.getElementById('chat-box');
    const chatInput = document.getElementById('chat-input');
    const sendBtn = document.getElementById('send-btn');

    // Funcionalidad para abrir/cerrar
    openChatBtn.addEventListener('click', () => {
        chatContainer.style.display = 'flex';
        openChatBtn.style.display = 'none';
    });

    closeChatBtn.addEventListener('click', () => {
        chatContainer.style.display = 'none';
        openChatBtn.style.display = 'block';
    });

    // Función para añadir mensaje al chatbox
    function addMessage(message, sender) {
        const msgDiv = document.createElement('div');
        msgDiv.classList.add('chat-message', `${sender}-message`);
        msgDiv.textContent = message;
        chatBox.appendChild(msgDiv);
        chatBox.scrollTop = chatBox.scrollHeight; // Scroll automático al final
    }

    // Función para enviar mensaje al chatbot
    async function sendMessage() {
        const userMessage = chatInput.value.trim();
        if (userMessage === '') return;

        addMessage(userMessage, 'user');
        chatInput.value = '';

        // Indicador de "escribiendo..."
        addMessage('Escribiendo...', 'gemini');
        const typingMessage = chatBox.lastChild;

        try {
            const response = await fetch(CHATBOT_API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ message: userMessage })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            const botResponse = data.response || 'Lo siento, no pude obtener una respuesta.';

            // Reemplazar el mensaje de "escribiendo" con la respuesta real
            typingMessage.textContent = botResponse;
            typingMessage.classList.remove('gemini-message');
            typingMessage.classList.add('gemini-message'); // Asegura que se mantenga el estilo
            
        } catch (error) {
            console.error('Error al conectar con la API de Replit:', error);
            typingMessage.textContent = 'Error de conexión. Inténtalo más tarde.';
        }
    }

    // Eventos de envío
    sendBtn.addEventListener('click', sendMessage);
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    // Mensaje de bienvenida inicial (opcional)
    document.addEventListener('DOMContentLoaded', () => {
        // Retraso para que el usuario vea la página primero
        setTimeout(() => {
            addMessage("Hola! Soy tu asistente de Vitafit Coach. ¿En qué puedo ayudarte hoy?", 'gemini');
        }, 500);
    });

</script>
</body>
</html>