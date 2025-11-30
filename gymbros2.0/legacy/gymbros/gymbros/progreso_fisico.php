<?php
// progreso_fisico.php
include("conexion.php");
session_start();

// 1. Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: iniciar_sesion.php");
    exit();
}

// CONSTANTE DE PUNTOS POR ESTABLECER LA META
const PUNTOS_POR_META_ESTABLECIDA = 100;

$id_usuario = $_SESSION['id_usuario'];
$nombre_usuario = htmlspecialchars($_SESSION['usuario']);
$mensaje_estado = "";

// 2. Obtener los mensajes de estado (éxito, error o meta cumplida)
if (isset($_GET['status'])) {
    $puntos_ganados = $_GET['points'] ?? 0;
    $bonificaciones = urldecode($_GET['bonuses'] ?? 'Ninguna.');

    if ($_GET['status'] == 'success') {
        $mensaje_estado = "<div class='alerta success'>✅ Progreso físico registrado con éxito! Ganaste **{$puntos_ganados} puntos**. Bonificaciones: {$bonificaciones}.</div>";
    } elseif ($_GET['status'] == 'meta_cumplida') {
        // Puntos por cumplir la meta (asumo 100 puntos extra por cumplimiento)
        // Usamos $puntos_ganados para el mensaje, asegurando que se pasó por la URL.
        $mensaje_estado = "<div class='alerta reward'>🎯 ¡META MENSUAL CUMPLIDA! 🎉 Has ganado **{$puntos_ganados} puntos** extra por tu constancia.</div>";
    } elseif ($_GET['status'] == 'error') {
        // Este mensaje de error puede contener la advertencia de meta agresiva.
        $mensaje_estado = "<div class='alerta error'>❌ Error: " . htmlspecialchars($_GET['msg'] ?? 'Ocurrió un error.') . "</div>";
    }
}

// 3. Obtener Metas y Último Progreso
$meta_actual = null;
$ultimo_progreso = null;
$fecha_hoy = date("Y-m-d");

// A. Meta Mensual (Buscamos la meta activa para este mes)
$fecha_inicio_mes = date('Y-m-01');
$sql_meta = $conn->prepare("SELECT id_meta, peso_inicial, peso_meta, meta_alcanzada FROM metas_peso_mensual WHERE id_usuario = ? AND fecha_inicio_mes = ?");
$sql_meta->bind_param("is", $id_usuario, $fecha_inicio_mes);
$sql_meta->execute();
$resultado_meta = $sql_meta->get_result();
if ($fila_meta = $resultado_meta->fetch_assoc()) {
    $meta_actual = $fila_meta;
}
$sql_meta->close();

// B. Último Progreso Registrado
$sql_ultimo = $conn->prepare("SELECT peso_kg, altura_cm, imc FROM progreso_fisico WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 1");
$sql_ultimo->bind_param("i", $id_usuario);
$sql_ultimo->execute();
$resultado_ultimo = $sql_ultimo->get_result();
if ($fila_ultimo = $resultado_ultimo->fetch_assoc()) {
    $ultimo_progreso = $fila_ultimo;
}
$sql_ultimo->close();


// 4. Obtener Historial de Progreso
$historial_progreso = [];
$sql_historial = $conn->prepare("SELECT fecha, peso_kg, imc, puntos_ganados FROM progreso_fisico WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 10");
$sql_historial->bind_param("i", $id_usuario);
$sql_historial->execute();
$resultado_historial = $sql_historial->get_result();
while ($fila_historial = $resultado_historial->fetch_assoc()) {
    $historial_progreso[] = $fila_historial;
}
$sql_historial->close();

$conn->close();

// Función para determinar el estado del IMC
function get_imc_status($imc) {
    if ($imc < 18.5) return ['color' => '#64B5F6', 'texto' => 'Bajo peso'];
    if ($imc < 25) return ['color' => '#81C784', 'texto' => 'Peso normal'];
    if ($imc < 30) return ['color' => '#FFB74D', 'texto' => 'Sobrepeso'];
    return ['color' => '#E57373', 'texto' => 'Obesidad'];
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Progreso Físico | Vitafit</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700;900&display=swap" rel="stylesheet">
 <style>
        /* 🎨 MISMA PALETA QUE mi_diario.php */
        :root{ --bg:#0f1112; --muted:#a0a0a0; --accent:#ffd800; --card:#1a1b1c; --radius:18px; }
        body{ margin:0; font-family:"Montserrat",sans-serif; background:linear-gradient(180deg,#0d0e0f 0%,#111213 100%); color:#e9e9e9; padding:40px; }
        .contenedor-diario{ max-width:900px; margin:0 auto; display:flex; gap:30px; }
        .columna-principal,.columna-secundaria{ flex:1; }
        h1{ font-size:32px; font-weight:900; color:var(--accent); margin-bottom:20px; }
        h2{ font-size:20px; font-weight:700; margin-top:0; margin-bottom:15px; border-bottom:2px solid var(--accent); padding-bottom:5px; }

        .caja-formulario,.caja-resumen,.caja-historial{ background:var(--card); padding:30px; border-radius:var(--radius); box-shadow:0 8px 25px rgba(0,0,0,0.5); margin-bottom:30px; }
        .input-grupo label{ display:block; margin-bottom:8px; font-weight:500; color:#d6d6d6; font-size:14px; }
        .input-grupo input[type="text"],.input-grupo input[type="number"],.input-grupo select{
            width:100%; padding:12px 15px; border:1px solid rgba(255,255,255,0.1);
            border-radius:10px; background-color:#111213; color:#e9e9e9; font-size:14px; margin-bottom:20px;
        }
        .btn-principal{ background:var(--accent); color:#111; padding:12px 18px; border:none; border-radius:999px;
            font-weight:700; cursor:pointer; font-size:16px; transition:transform 0.3s; width:100%; }
        .btn-principal:hover{ transform:translateY(-3px); box-shadow:0 6px 15px rgba(255,216,0,0.4); background:#ffde33; }

        /* Resumen y meta */
        .resumen-meta{ border:2px solid var(--accent); padding:20px; border-radius:10px; margin-bottom:20px; }
        .resumen-meta p{ margin:5px 0; font-size:14px; }
        .resumen-meta strong{ font-size:16px; color:#fff; }

        .historial-item{ display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px dashed rgba(255,255,255,0.1); font-size:14px; }
        .historial-item:last-child{ border-bottom:none; }
        .historial-item span{ font-weight:700; }

        /* Alertas */
        .alerta{ padding:15px; margin-bottom:20px; border-radius:10px; font-weight:500; font-size:14px; }
        .alerta.success{ background:rgba(76,175,80,0.1); border:1px solid #4CAF50; color:#4CAF50; }
        .alerta.error{ background:rgba(244,67,54,0.1); border:1px solid #F44336; color:#F44336; }
        .alerta.reward{ background:rgba(255,216,0,0.2); border:1px solid var(--accent); color:#ffeb3b; font-size:16px; }

        @media(max-width:768px){ .contenedor-diario{ flex-direction:column; } }
    </style>
</head>
<body>
    <div class="contenedor-diario">
        <div class="columna-principal">
            <h1>Progreso Físico de <?php echo $nombre_usuario; ?> 📊</h1>
            
            <?php echo $mensaje_estado; ?>

            <div class="caja-formulario">
                <h2>📝 Nuevo Registro de Medidas</h2>
                <form action="progreso_fisico_procesar.php" method="post">
                    
                    <?php if (!$meta_actual): ?>
                        <div class="input-grupo" style="border: 1px dashed #ffeb3b; padding: 15px; border-radius: 10px; margin-bottom: 25px;">
                            <p style="font-weight: 700; color: #ffeb3b;">¡Establece tu Meta Mensual!</p>
                            <label for="peso_meta">Meta de Peso para Fin de Mes (Kg)</label>
                            <input type="number" step="0.1" id="peso_meta" name="peso_meta" required placeholder="Ej: 78.5">
                            <p style="font-size: 13px; color: var(--muted); margin-top: -15px;">Solo debes establecer tu meta al inicio del mes. ¡Establecerla te da **+<?php echo PUNTOS_POR_META_ESTABLECIDA; ?> puntos**!</p>
                            <input type="hidden" name="puntos_meta_establecida" value="<?php echo PUNTOS_POR_META_ESTABLECIDA; ?>">
                        </div>
                    <?php endif; ?>

                    <div class="input-grupo">
                        <label for="peso_kg">Peso Actual (Kg)</label>
                        <input type="number" step="0.1" id="peso_kg" name="peso_kg" required placeholder="Ej: 80.2">
                    </div>

                    <div class="input-grupo">
                        <label for="altura_cm">Altura (cm) - Solo se registra una vez</label>
                        <input type="number" id="altura_cm" name="altura_cm" required placeholder="Ej: 175" value="<?php echo $ultimo_progreso ? htmlspecialchars($ultimo_progreso['altura_cm']) : ''; ?>">
                    </div>

                    <div class="input-grupo">
                        <label for="cintura_cm">Circunferencia de Cintura (cm) - Opcional</label>
                        <input type="number" step="0.1" id="cintura_cm" name="cintura_cm" placeholder="Ej: 90.5">
                    </div>

                    <p style="font-size: 13px; color: var(--muted); margin-top: -15px;">
                        Tu registro te otorga **+3 puntos** base.
                    </p>

                    <button type="submit" class="btn-principal">Guardar Medición y Actualizar Progreso</button>
                </form>
            </div>
            
            <div class="caja-historial">
                <h2>⌚ Historial Reciente</h2>
                <?php if (!empty($historial_progreso)): ?>
                    <?php foreach ($historial_progreso as $item): ?>
                        <?php $imc_status = get_imc_status($item['imc']); ?>
                        <div class="historial-item">
                            <span><?php echo date('d/M/Y', strtotime($item['fecha'])); ?></span>
                            <div>
                                **Peso:** <?php echo number_format($item['peso_kg'], 1); ?> Kg | 
                                **IMC:** <span style="color: <?php echo $imc_status['color']; ?>;"><?php echo number_format($item['imc'], 2); ?> (<?php echo $imc_status['texto']; ?>)</span> |
                                **Puntos:** <span style="color: var(--accent);">+<?php echo $item['puntos_ganados']; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: var(--muted);">Aún no tienes registros físicos. ¡Empieza hoy!</p>
                <?php endif; ?>
            </div>

        </div>

        <div class="columna-secundaria">
            <div class="caja-resumen">
                <h2>📈 Resumen Actual</h2>
                <?php if ($ultimo_progreso): ?>
                    <?php $imc_status_actual = get_imc_status($ultimo_progreso['imc']); ?>
                    <p>Último Peso Registrado: **<?php echo number_format($ultimo_progreso['peso_kg'], 1); ?> Kg**</p>
                    <p>Altura Registrada: **<?php echo $ultimo_progreso['altura_cm']; ?> cm**</p>
                    <p>Índice de Masa Corporal (IMC): 
                        <span style="font-weight: 700; color: <?php echo $imc_status_actual['color']; ?>;">
                            **<?php echo number_format($ultimo_progreso['imc'], 2); ?>** (<?php echo $imc_status_actual['texto']; ?>)
                        </span>
                    </p>
                <?php else: ?>
                    <p style="color: var(--muted);">Necesitas registrar tu primera medición.</p>
                <?php endif; ?>
            </div>

            <div class="caja-resumen">
                <h2>🎯 Meta Mensual</h2>
                <?php 
                    $meta_cumplida_check = false;
                    if ($meta_actual): 
                ?>
                    <div class="resumen-meta">
                        <p>Inicio de Mes: **<?php echo number_format($meta_actual['peso_inicial'], 1); ?> Kg**</p>
                        <p>Meta: **<?php echo number_format($meta_actual['peso_meta'], 1); ?> Kg**</p>
                        <?php 
                            $diferencia_meta = $meta_actual['peso_meta'] - $meta_actual['peso_inicial'];
                            $tipo_meta = $diferencia_meta > 0 ? 'Ganar' : 'Perder';
                            
                            $peso_a_lograr = $meta_actual['peso_meta'];
                            
                            if ($ultimo_progreso) {
                                $progreso_actual = $ultimo_progreso['peso_kg'];
                                
                                $meta_alcanzada_ahora = 
                                    ($tipo_meta == 'Perder' && $progreso_actual <= $peso_a_lograr) || 
                                    ($tipo_meta == 'Ganar' && $progreso_actual >= $peso_a_lograr);
                                
                                if ($meta_actual['meta_alcanzada'] || $meta_alcanzada_ahora) {
                                    echo "<p class='progreso' style='color: #4CAF50; font-size: 24px;'>🎉 ¡META CUMPLIDA! 🎉</p>";
                                    $meta_cumplida_check = true;
                                } else {
                                    $peso_mostrar = abs($peso_a_lograr - $progreso_actual);
                                    echo "<p class='progreso' style='font-size: 24px;'>Faltan: **" . number_format($peso_mostrar, 1) . "** Kg para la meta.</p>";
                                }
                                
                            } else {
                                echo "<p class='progreso'>No hay registros de progreso.</p>";
                            }
                            
                        ?>
                        <p style="font-size: 13px; color: var(--muted);">Objetivo: **<?php echo number_format(abs($diferencia_meta), 1); ?> Kg** de <?php echo $tipo_meta; ?></p>
                    </div>
                <?php else: ?>
                    <p style="color: var(--muted);">No has establecido tu meta de peso para este mes. ¡Regístrala en el formulario!</p>
                <?php endif; ?>
            </div>
            
            <div class="caja-resumen" style="border-left: 5px solid var(--accent);">
                <h2>💡 Siguientes Pasos y Soporte</h2>
                
                <?php if ($meta_cumplida_check): ?>
                    <p style="font-weight: 700; color: #4CAF50;">¡Felicidades por alcanzar tu meta! El siguiente paso es:</p>
                    <ul style="padding-left: 20px;">
                        <li>**Establecer una nueva meta** (en tu próximo registro del mes, si ya terminó el actual).</li>
                        <li>**Revisar tu mantenimiento** si es que llegaste a tu peso ideal.</li>
                    </ul>
                <?php else: ?>
                    <p style="font-weight: 700; color: #ffeb3b;">¿Necesitas ayuda para alcanzar tu meta?</p>
                <?php endif; ?>

                <p style="font-size: 14px; margin-top: 15px;">
                    Para una progresión efectiva y segura, la **nutrición y el entrenamiento son clave**. Te recomendamos:
                </p>

                <div style="background: rgba(255, 216, 0, 0.2); padding: 15px; border-radius: 10px; margin-top: 15px;">
<p style="font-weight: 700; margin-top: 0; color: #fff;">
                        **1. Consulta Nutricional Calificada:**
                    </p>
                    <p style="font-size: 13px; color: #d6d6d6;">
                        Busca un **Nutricionista o Dietista Certificado** para que te diseñe un plan de alimentación que se adapte a tus necesidades y meta específica (ganar/perder peso).
                    </p>
                </div>
                
                <div style="background: rgba(255, 216, 0, 0.2); padding: 15px; border-radius: 10px; margin-top: 10px;">
                    <p style="font-size: 13px; color: #d6d6d6;">
                        Considera trabajar con un **Entrenador Personal Certificado** para evaluar tu técnica y optimizar tu rutina.
                    </p>
                </div>

            </div>
            </div>
    </div>
</body>
</html>