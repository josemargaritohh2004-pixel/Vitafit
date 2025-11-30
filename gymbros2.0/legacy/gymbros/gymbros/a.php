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
    position: relative; 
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
 
/* --- Botones --- */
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

    /* ********* CAMBIO CLAVE AQUÍ: MASK-IMAGE AJUSTADO ********* */
    /* 1. Corregimos la posición del círculo a 50% 50% para que esté centrado en la imagen. */
    /* 2. Hacemos la transición más delgada (de 90% a 100%) para una viñeta sutil. */
    mask-image: radial-gradient(circle at 975% 50%, black 90%, transparent 100%);
}
/* Media Query para la imagen en móvil */
@media (max-width: 992px) {
    .hero-background img {
        height: 80%; 
        min-width: 80%;
        left: 50%; 
        /* Aplicamos el mismo principio de viñeta delgada en móvil */
        mask-image: radial-gradient(circle at 50% 50%, black 90%, transparent 100%); 
        -webkit-mask-image: radial-gradient(circle at 50% 50%, black 90%, transparent 100%);
    }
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

/* Elementos flotantes en el Hero */
.hero-features {
    display: flex;
    flex-direction: row; 
    gap: 40px; 
    margin-top: 40px;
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
/* Nuevo elemento de Callout en el hero */
.hero-callout {
    position: absolute;
    right: 60px; 
    bottom: 40px;
    background: rgba(255, 216, 0, 0.9);
    color: #111;
    padding: 15px 25px;
    border-radius: var(--radius);
    text-align: center;
    font-weight: 700;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    z-index: 15;
    min-width: 180px;
}
.hero-callout p {
    font-size: 16px;
    margin: 0;
    font-weight: 900;
}
.hero-callout span {
    display: block;
    font-size: 12px;
    font-weight: 500;
}
.hero-callout .icon {
    font-size: 24px;
    margin-bottom: 5px;
    line-height: 1;
}
 
/* --- Servicios Section (VitalFit's Resnages) --- */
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
.tarjeta{
    background: var(--card);
    padding: 25px; 
    border-radius: var(--radius);
    text-align: left; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.4);
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s, color 0.3s;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 200px; 
    position: relative;
}

/* ********* ESTILO HOVER APLICADO A TODAS LAS TARJETAS ********* */
.tarjeta:hover{
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.5), 0 0 15px var(--accent); /* Efecto de resplandor amarillo */
    background: var(--accent); /* Fondo AMARILLO */
    color: #111; /* Texto NEGRO */
}
.tarjeta:hover h3, 
.tarjeta:hover p,
.tarjeta:hover .icono {
    color: #111; /* Asegura el color negro para el texto e íconos en hover */
}
.tarjeta:hover .btn-bottom-right {
    background: #111; /* Fondo del botón de flecha negro */
    color: var(--accent); /* Flecha de color de acento */
}
/* *************************************************************** */

/* ⚠️ Ajuste para la clase .especial: Se resetea a los valores por defecto */
.tarjeta.especial{
    border: none; 
    background: var(--card); /* Fondo oscuro por defecto */
    color: #e9e9e9; /* Texto claro por defecto */
    box-shadow: 0 5px 15px rgba(0,0,0,0.4); /* Sombra oscura normal */
}
.tarjeta.especial h3 {
    color: #e9e9e9;
}
.tarjeta.especial p {
    color: var(--muted);
}
.tarjeta.especial .icono {
    color: var(--accent); /* El ícono se mantiene amarillo por defecto */
}
/* Fin de ajuste .especial. Al hacer hover, usa los estilos de .tarjeta:hover */

.tarjeta .icono{
    font-size: 30px; 
    margin-bottom: 10px;
    color: var(--accent); 
    line-height: 1;
    transition: color 0.3s;
}
/* La tarjeta.especial ya no necesita una definición de icono separada ya que cae a la regla de arriba. */

.tarjeta h3{
    font-size: 18px;
    font-weight: 800;
    color: #e9e9e9; 
    margin-top: 0;
    transition: color 0.3s;
}
.tarjeta p{
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 25px;
    flex-grow: 1;
    line-height: 1.4;
    transition: color 0.3s;
}
.tarjeta .btn-bottom-right {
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
.tarjeta.especial .btn-bottom-right {
    background: #282828; /* Se asegura de que inicie oscura */
    color: var(--accent);
}
.tarjeta.especial .btn-bottom-right:hover {
    background: #444; /* Un ligero cambio en hover si es especial, aunque .tarjeta:hover ya lo anula */
}

/* --- Footer --- */
footer{
    padding: 20px 48px;
    text-align: center;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    color: var(--muted);
    font-size: 12px;
}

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

/* Continuar (blanco premium con borde rojo) */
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

/* --- Media Queries --- */
@media (max-width: 992px) {
    header {
        padding: 18px 20px;
    }
    .hero {
        padding: 60px 20px;
        min-height: 400px;
    }
    .hero-texto {
        flex-direction: column; 
        text-align: center;
        gap: 30px;
    }
    .hero-contenido {
        text-align: center; 
        max-width: 100%;
        padding-top: 0;
    }
    .hero-contenido h1 {
        font-size: 44px;
    }
    .hero-background img {
        height: 80%; 
        min-width: 80%;
        left: 50%; 
        mask-image: radial-gradient(circle at 50% 50%, black 90%, transparent 100%); 
        -webkit-mask-image: radial-gradient(circle at 50% 50%, black 90%, transparent 100%);
    }
    .hero-callout {
        right: 50%;
        transform: translateX(50%);
        bottom: 20px;
    }
    .servicios {
        padding: 40px 20px;
    }
    .servicios-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    .hero-features {
        flex-direction: column;
        align-items: flex-start;
        margin-left: auto;
        margin-right: auto;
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
        flex-wrap: wrap; 
    }
    .bienvenida {
        order: -1; 
        width: 100%;
        text-align: center;
        margin-bottom: 10px;
    }
    .hero {
        min-height: 350px;
    }
    .hero-contenido h1 {
        font-size: 36px;
    }
}
    </style>
</head>
<body>
    <header>
        <div class="logo">Vita<span>fit</span></div>
        
        <nav>
            <ul>
                <li><a href="#">Mercado</a></li>
                <li><a href="#">Reporte</a></li>
                <li><a href="#">Visión</a></li>
                <li><a href="#">Aplicación</a></li>
                <li><a href="producto.php">Productos</a></li>
                <li><a href="#mision">Misión</a></li>
    <li><a href="#vision">Visión</a></li>
</ul>
        </nav>

        <div class="botones-header">
             <a href="#" class="btn-login" style="padding: 10px 10px; border: none; font-size: 16px; background: transparent; color: #fff;">&#128269;</a> 
            <?php if (isset($_SESSION['usuario'])): ?>
                <span class="bienvenida">👋 Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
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

            </div>
        </div>


        
     <?php if (!isset($_SESSION['usuario'])): ?>

    <!-- Usuario NO logueado → botón que sí manda a iniciar sesión -->
    <a href="iniciar_sesion.php" class="hero-callout-btn">
        <div class="hero-callout">
            <div class="icon">&#9974;</div>
            <p>Nuevo Plan Premium</p>
            <span>Clase de Rutina Completa</span>
        </div>
    </a>

<?php else: ?>

    <!-- Usuario logueado PERO sin plan premium → botón que muestra el mensaje rojo -->
    <div class="hero-callout hero-callout-btn" id="btnPremiumBloqueado" style="cursor: pointer;">
        <div class="icon">&#9974;</div>
        <p>Nuevo Plan Premium</p>
        <span>Clase de Rutina Completa</span>
    </div>


<div id="premium-alert" class="hero-callout" 
  style="cursor: default; background: #ff3c3c; color: #fff; display:none;">
  <div class="icon">⚠️</div>
  <p>Primero debes pagar el plan premium</p>
  <span>Acceso restringido</span>

   <div class="premium-buttons">
      <button id="premium-cancel" class="premium-btn">Cancelar</button>
      <button id="premium-continue" class="premium-btn">Continuar</button>
  </div>
</div>


<?php endif; ?>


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

            
        </div>
    </section>

    <footer>
        <p>© 2025 Vitafit. Todos los derechos reservados.</p>
    </footer>

    <!-- NUEVAS SECCIONES -->
    <section id="mision" class="servicios">
        <div class="servicios-header">
            <h2>Misión</h2>
        </div>
        <div class="tarjetas">
            <div class="tarjeta">
                <h3>Salud integral, resultados reales</h3>
                <p>En VitalFit impulsamos el bienestar mediante entrenamiento inteligente, nutrición práctica y acompañamiento profesional, creando hábitos sostenibles que mejoran cuerpo y mente.</p>
            </div>
            <div class="tarjeta">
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
            <div class="tarjeta">
                <h3>Liderar el fitness consciente</h3>
                <p>Ser la plataforma de referencia en salud integral en Latinoamérica, combinando ciencia, datos y empatía para transformar la forma en que nos cuidamos.</p>
            </div>
            <div class="tarjeta">
                <h3>Impacto sostenible</h3>
                <p>Inspirar una cultura de movimiento y equilibrio que trascienda el gimnasio, elevando el bienestar de nuestras comunidades a largo plazo.</p>
            </div>
        </div>
    </section>


<script>
document.addEventListener("DOMContentLoaded", function() {

    const premiumBtn = document.querySelector(".hero-callout-btn");
    const restrictedBox = document.getElementById("premium-alert");

    const btnCancel = document.getElementById("premium-cancel");
    const btnContinue = document.getElementById("premium-continue");

    if (premiumBtn && restrictedBox) {

        premiumBtn.addEventListener("click", function(event) {
            event.preventDefault();
            restrictedBox.style.display = "block";
        });
    }

    // Cerrar alerta
    if (btnCancel) {
        btnCancel.addEventListener("click", function() {
            restrictedBox.style.display = "none";
        });
    }

    // Continuar → aquí va tu acción
    if (btnContinue) {
        btnContinue.addEventListener("click", function() {
            // Cambia esta línea por lo que necesites
            window.location.href = "planes.php"; 
        });
    }

});
</script>
</body>
</html>

