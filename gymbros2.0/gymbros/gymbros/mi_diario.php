<?php
// mi_diario.php
include("conexion.php");
session_start();

// 1. Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: iniciar_sesion.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$nombre_usuario = htmlspecialchars($_SESSION['usuario']);
$mensaje_estado = "";

// 2. Obtener los mensajes de estado (éxito, error o recompensa)
if (isset($_GET['status'])) {
    // La variable $puntos_ganados obtendrá el valor de 'points' de la URL (ej: 100)
    $puntos_ganados = $_GET['points'] ?? 0;
    $bonificaciones = urldecode($_GET['bonuses'] ?? 'Ninguna.');

    if ($_GET['status'] == 'success') {
        $mensaje_estado = "<div class='alerta success'>✅ Progreso registrado con éxito! Ganaste **{$puntos_ganados} puntos**. Bonificaciones: {$bonificaciones}.</div>";
    } elseif ($_GET['status'] == 'meta_cumplida') {
        // Muestra los puntos ganados por la meta.
        $mensaje_estado = "<div class='alerta reward'>🎯 ¡META MENSUAL CUMPLIDA! 🎉 Has ganado **{$puntos_ganados} puntos** extra por tu constancia.</div>";
    } elseif ($_GET['status'] == 'reward_unlocked') {
        $recompensa = htmlspecialchars($_GET['reward_name'] ?? 'Una recompensa');
        $mensaje_estado = "<div class='alerta reward'>🏆 ¡RECOMPENSA DESBLOQUEADA! 🎉 Has ganado **{$recompensa}** y **{$puntos_ganados} puntos**. Bonificaciones: {$bonificaciones}.</div>";
    } elseif ($_GET['status'] == 'error') {
        $mensaje_estado = "<div class='alerta error'>❌ Error: " . htmlspecialchars($_GET['msg'] ?? 'Ocurrió un error.') . "</div>";
    }
}

// 3. Obtener Puntos Totales
// ESTA ES LA CLAVE: El valor se lee DIRECTAMENTE de la base de datos,
// por lo que debe haber sido actualizado ANTES de la redirección.
$puntos_totales = 0;
$sql_puntos = $conn->prepare("SELECT puntos_totales FROM puntuacion_usuario WHERE id_usuario = ?");
$sql_puntos->bind_param("i", $id_usuario);
$sql_puntos->execute();
$resultado_puntos = $sql_puntos->get_result();
if ($fila = $resultado_puntos->fetch_assoc()) {
    $puntos_totales = $fila['puntos_totales'];
}
$sql_puntos->close();

// 4. Obtener Recompensas (Disponibles y Obtenidas)
$sql_recompensas = "
    SELECT r.nombre, r.descripcion, r.puntos_requeridos,
            CASE WHEN ro.id_recompensa IS NOT NULL THEN 1 ELSE 0 END as obtenida
    FROM recompensas r
    LEFT JOIN recompensas_obtenidas ro 
    ON r.id_recompensa = ro.id_recompensa AND ro.id_usuario = ?
    ORDER BY r.puntos_requeridos ASC
";
$sql_recompensas_stmt = $conn->prepare($sql_recompensas);
$sql_recompensas_stmt->bind_param("i", $id_usuario);
$sql_recompensas_stmt->execute();
$resultado_recompensas = $sql_recompensas_stmt->get_result();

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Mi Diario | Vitafit</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
    <style>
        /* Estilos base */
        :root{ --bg:#0f1112; --muted:#a0a0a0; --accent:#ffd800; --card:#1a1b1c; --radius:18px; }
        body{ margin:0; font-family: "Montserrat", sans-serif; background: linear-gradient(180deg,#0d0e0f 0%, #111213 100%); color:#e9e9e9; padding: 40px; }
        .contenedor-diario { max-width: 900px; margin: 0 auto; display: flex; gap: 30px; }
        .columna-principal, .columna-secundaria { flex: 1; }
        h1 { font-size: 32px; font-weight: 900; color: var(--accent); margin-bottom: 20px; }
        h2 { font-size: 20px; font-weight: 700; margin-top: 0; margin-bottom: 15px; border-bottom: 2px solid var(--accent); padding-bottom: 5px; }
        
        /* Estilos del Formulario */
        .caja-formulario, .caja-recompensas { background: var(--card); padding: 30px; border-radius: var(--radius); box-shadow: 0 8px 25px rgba(0,0,0,0.5); }
        .input-grupo label { display: block; margin-bottom: 8px; font-weight: 500; color: #d6d6d6; font-size: 14px; }
        .input-grupo input[type="text"], .input-grupo textarea, .input-grupo select { width: 100%; padding: 12px 15px; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; background-color: #111213; color: #e9e9e9; font-size: 14px; font-family: "Montserrat", sans-serif; margin-bottom: 20px; }
        .checkbox-label { display: flex; align-items: center; margin-bottom: 20px; font-weight: 500; }
        .checkbox-label input[type="checkbox"] { margin-right: 10px; width: 20px; height: 20px; accent-color: var(--accent); }
        .btn-principal { background: var(--accent); color: #111; padding: 12px 18px; border: none; border-radius: 999px; font-weight: 700; cursor: pointer; font-size: 16px; transition: transform 0.3s; width: 100%; }
        .btn-principal:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(255,216,0,0.4); background: #ffde33; }

        /* Estilos de Puntos y Recompensas */
        .caja-puntos { text-align: center; background: var(--accent); color: #111; padding: 15px; border-radius: var(--radius); margin-bottom: 20px; }
        .caja-puntos p { margin: 0; font-size: 14px; font-weight: 700; }
        .caja-puntos span { display: block; font-size: 36px; font-weight: 900; line-height: 1; }
        
        .item-recompensa { margin-bottom: 15px; padding: 15px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.1); }
        .recompensa-titulo { font-weight: 700; font-size: 16px; margin: 0 0 5px 0; }
        .recompensa-desc { font-size: 13px; color: var(--muted); margin: 0; }
        .recompensa-obtenida { background: rgba(0, 150, 0, 0.2); border-color: #4CAF50; }
        .recompensa-pendiente { background: rgba(255, 216, 0, 0.1); border-color: var(--accent); }
        .estado-recompensa { font-size: 12px; font-weight: 700; margin-top: 5px; }

        /* Estilos de Alertas */
        .alerta { padding: 15px; margin-bottom: 20px; border-radius: 10px; font-weight: 500; font-size: 14px; }
        .alerta.success { background: rgba(76, 175, 80, 0.1); border: 1px solid #4CAF50; color: #4CAF50; }
        .alerta.error { background: rgba(244, 67, 54, 0.1); border: 1px solid #F44336; color: #F44336; }
        .alerta.reward { background: rgba(255, 216, 0, 0.2); border: 1px solid var(--accent); color: #ffeb3b; font-size: 16px; }

        @media (max-width: 768px) { .contenedor-diario { flex-direction: column; } }
    </style>
</head>
<body>
    <div class="contenedor-diario">
        <div class="columna-principal">
            <h1>Bienvenido a tu Diario, <?php echo $nombre_usuario; ?> 👋</h1>
            
            <?php echo $mensaje_estado; ?>

            <div class="caja-formulario">
                <h2>✍️ Registra tu Progreso de Hoy</h2>
                <form action="mi_diario_procesar.php" method="post">

                    <p style="font-size: 14px; font-weight: 500;">
                        Tu registro diario base te otorga **+2 puntos**.
                    </p>

                    <div class="input-grupo" style="border: 1px dashed #ffd800; padding: 15px; border-radius: 10px; margin-bottom: 25px;">
                        <label class="checkbox-label" style="font-size: 16px;">
                            <input type="checkbox" name="meta_semanal_completada" value="1">
                            **✅ Completé mi Meta de Entrenamiento de esta semana.** (¡+10 puntos!)
                        </label>
                        <p style="font-size: 13px; color: var(--muted); margin: 0; padding-left: 30px;">
                            Marca solo si has completado el objetivo que te propusiste al inicio de la semana.
                        </p>
                    </div>

                    <div class="input-grupo">
                        <label for="calidad">⭐ Calidad de mi Entrenamiento (1=Pobre, 5=Excelente)</label>
                        <select id="calidad" name="calidad" required>
                            <option value="1">1 - Pobre</option>
                            <option value="2">2 - Regular</option>
                            <option value="3" selected>3 - Bueno (Activa 'Progreso Aceptable' | +5 puntos)</option>
                            <option value="4">4 - Muy Bueno (Activa 'Progreso Aceptable' | +5 puntos)</option>
                            <option value="5">5 - Excelente (Activa 'Progreso Aceptable' | +5 puntos)</option>
                        </select>
                    </div>
                    
                    <div class="input-grupo">
                        <label for="nota">📝 Notas y Reflexiones (Opcional)</label>
                        <textarea id="nota" name="nota" rows="3" placeholder="Ej: Me sentí fuerte en press de banca, pero me faltó energía al final..."></textarea>
                    </div>

                    <button type="submit" class="btn-principal">Guardar Progreso y Ganar Puntos</button>
                </form>
            </div>
            
            <a href="index.php" style="display: block; text-align: center; margin-top: 20px; color: var(--muted); text-decoration: none;">← Volver a la página principal</a>

        </div>

        <div class="columna-secundaria">
            <div class="caja-puntos">
                <p>Tu Puntaje Total</p>
                <span><?php echo number_format($puntos_totales); ?></span>
                <p>PUNTOS</p>
            </div>

            <div class="caja-recompensas">
                <h2>🏆 Mis Recompensas</h2>
                <?php if ($resultado_recompensas->num_rows > 0): ?>
                    <?php while ($recompensa = $resultado_recompensas->fetch_assoc()): ?>
                        <?php 
                            $clase = $recompensa['obtenida'] ? 'recompensa-obtenida' : 'recompensa-pendiente';
                            $estado_texto = $recompensa['obtenida'] 
                                ? "¡OBTENIDA! - Válida para canjear." 
                                : "Faltan " . ($recompensa['puntos_requeridos'] - $puntos_totales) . " Pts.";
                            $icono = $recompensa['obtenida'] ? '✔️' : '🎯';
                            
                            $color_desc = $recompensa['obtenida'] ? '#b3e8b5' : 'var(--muted)'; 
                        ?>
                        <div class="item-recompensa <?php echo $clase; ?>">
                            <p class="recompensa-titulo"><?php echo $icono . " " . htmlspecialchars($recompensa['nombre']); ?></p>
                            <p class="recompensa-desc" style="color: <?php echo $color_desc; ?>;"><?php echo htmlspecialchars($recompensa['descripcion']); ?></p>
                            <p class="estado-recompensa">
                                <?php echo $recompensa['obtenida'] ? '✅' : '⏳'; ?> 
                                **Puntos Requeridos:** <?php echo $recompensa['puntos_requeridos']; ?> Pts. | 
                                **Estado:** <?php echo $estado_texto; ?>
                            </p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: var(--muted);">No hay recompensas definidas aún.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>