<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planes Premium | Vitafit</title>

<style>
/* ----------------------------------------------------- */
/* -------------------  ESTILOS BASE  ------------------- */
/* ----------------------------------------------------- */

body{
    margin:0;
    font-family: "Montserrat", sans-serif;
    background:#0f1112;
    color:#fff;
}

header{
    background:#0d0e0f;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

.logo{
    font-size:24px;
    font-weight:900;
}
.logo span{
    color:#ffd800;
}

nav ul{
    display:flex;
    gap:20px;
    list-style:none;
    margin:0;
    padding:0;
}
nav ul li a{
    color:#ddd;
    text-decoration:none;
    font-size:14px;
}
nav ul li a:hover{
    color:#ffd800;
}

/* Botones */
.btn{
    padding:10px 20px;
    border-radius:50px;
    text-decoration:none;
    font-weight:700;
    font-size:14px;
    transition:0.3s;
}
.btn-login{
    border:1px solid #ffd800;
    color:#ffd800;
    background:transparent;
}
.btn-login:hover{
    background:#ffd800;
    color:#111;
}
.btn-registro{
    background:#ffd800;
    color:#111;
}
.btn-registro:hover{
    background:#ffea60;
}

/* ----------------------------------------------------- */
/* -------------------  SECCIÓN PLANES  ---------------- */
/* ----------------------------------------------------- */

.planes-section{
    padding:70px 25px;
    max-width:1200px;
    margin:auto;
    text-align:center;
}

.planes-section h2{
    font-size:36px;
    font-weight:900;
    margin-bottom:15px;
    color:#ffd800;
}

.planes-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
    margin-top:40px;
}

.plan-card{
    background:#1b1c1d;
    padding:30px;
    border-radius:18px;
    text-align:center;
    transition:0.3s;
    border:1px solid transparent;
}

.plan-card:hover{
    transform:translateY(-8px);
    border-color:#ffd800;
    box-shadow:0 0 20px rgba(255,216,0,0.2);
}

.plan-card h3{
    font-size:22px;
    margin-bottom:10px;
    font-weight:800;
}

.precio{
    font-size:42px;
    font-weight:900;
    margin:15px 0;
    color:#ffd800;
}

.plan-card p{
    font-size:14px;
    color:#bbb;
}

.btn-plan{
    margin-top:20px;
    padding:12px 20px;
    border-radius:50px;
    font-weight:800;
    background:#ffd800;
    color:#111;
    text-decoration:none;
    display:inline-block;
}
.btn-plan:hover{
    background:#ffef80;
}

/* Footer */
footer{
    text-align:center;
    padding:25px;
    color:#999;
    margin-top:40px;
    border-top:1px solid rgba(255,255,255,0.1);
}
</style>
</head>

<body>

<header>
    <div class="logo">Vita<span>fit</span></div>

    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="clases.php">Clases</a></li>
            <li><a href="#">Nutrición</a></li>
            <li><a href="producto.php">Productos</a></li>
        </ul>
    </nav>

    <div>
        <?php if (isset($_SESSION['usuario'])): ?>
            <span>👋 Hola, <?php echo $_SESSION['usuario']; ?></span>
            <a href="logout.php" class="btn btn-login" style="margin-left:10px;">Salir</a>
        <?php else: ?>
            <a href="iniciar_sesion.php" class="btn btn-login">Login</a>
            <a href="registrar_cuenta.php" class="btn btn-registro">Sign-up</a>
        <?php endif; ?>
    </div>
</header>


<section class="planes-section">
    <h2>Elige tu Plan Premium</h2>
    <p>Aqui podras tener rutinas personalizadas por parte de un coach.</p>

    <div class="planes-grid">

        <!-- PLAN 1 MES -->
        <div class="plan-card">
            <h3>Plan 1 Mes</h3>
            <div class="precio">$100</div>
            <p>Acceso completo al sistema y beneficios premium.</p>
            <a href="pago.php?plan=1mes&precio=100" class="btn-plan">Comprar 1 Mes</a>
        </div>

        <!-- PLAN 6 MESES -->
        <div class="plan-card">
            <h3>Plan 6 Meses</h3>
            <div class="precio">$500</div>
            <p>Ahorra más con este plan semestral.</p>
            <a href="pago.php?plan=6meses&precio=500" class="btn-plan">Comprar 6 Meses</a>
        </div>

        <!-- PLAN 1 AÑO -->
        <div class="plan-card">
            <h3>Plan 1 Año</h3>
            <div class="precio">$1000</div>
            <p>Mejor precio garantizado por un año completo.</p>
            <a href="pago.php?plan=1anio&precio=1000" class="btn-plan">Comprar 1 Año</a>
        </div>

    </div>
</section>

<footer>
    © 2025 Vitafit - Todos los derechos reservados.
</footer>

</body>
</html>
