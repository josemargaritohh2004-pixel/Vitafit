<?php
// mi_diario_procesar.php
include("conexion.php");
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: iniciar_sesion.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$fecha_registro = date("Y-m-d");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 0. Verificar si ya registró hoy
    $sql_check = $conn->prepare("SELECT COUNT(*) FROM progreso_diario WHERE id_usuario = ? AND fecha = ?");
    $sql_check->bind_param("is", $id_usuario, $fecha_registro);
    $sql_check->execute();
    $resultado_check = $sql_check->get_result()->fetch_row();
    $sql_check->close();

    if ($resultado_check[0] > 0) {
        header("Location: mi_diario.php?status=error&msg=Ya has registrado tu progreso el día de hoy.");
        exit();
    }
    
    // --- 1. ETAPA: CÁLCULO DE PUNTOS DIARIOS ---
    $calidad_entrenamiento = (int)($_POST['calidad'] ?? 1);
    $meta_semanal_completada = isset($_POST['meta_semanal_completada']) ? 1 : 0;
    $nota = $_POST['nota'] ?? null;
    $puntos_a_otorgar = 0;
    $bonificaciones_ganadas = []; 

    // A. Registrar una entrada diaria: +2 puntos
    $puntos_a_otorgar += 2;
    $bonificaciones_ganadas[] = "Entrada Diaria (+2)";
    
    // B. Progreso aceptable (Calidad >= 3): +5 puntos
    $progreso_aceptable_flag = 0;
    if ($calidad_entrenamiento >= 3) {
        $puntos_a_otorgar += 5;
        $progreso_aceptable_flag = 1;
        $bonificaciones_ganadas[] = "Progreso Aceptable (+5)";
    }

    // C. Completar meta semanal: +10 puntos
    if ($meta_semanal_completada) {
        $puntos_a_otorgar += 10;
        $bonificaciones_ganadas[] = "Meta Semanal (+10)";
    }

    // --- GUARDAR ENTRADA EN `progreso_diario` ---
    $sql_progreso = $conn->prepare("INSERT INTO progreso_diario (id_usuario, fecha, entrenamiento_completado, calidad_entrenamiento, nota, puntos_ganados) VALUES (?, ?, ?, ?, ?, ?)");
    $sql_progreso->bind_param("isisii", $id_usuario, $fecha_registro, $progreso_aceptable_flag, $calidad_entrenamiento, $nota, $puntos_a_otorgar);
    
    if (!$sql_progreso->execute()) {
        $conn->close();
        header("Location: mi_diario.php?status=error&msg=Error al guardar progreso.");
        exit();
    }
    $sql_progreso->close();


    // --- 2. ETAPA: BONIFICACIÓN POR CONSTANCIA (7 Días) ---
    $puntos_bono_extra = 0;
    
    // Rango: Hoy y los 6 días anteriores.
    $fecha_hace_7_dias = date("Y-m-d", strtotime("-6 days")); 

    // Contar si el usuario tiene 7 entradas de progreso ACEPTABLE (calidad >= 3) en los últimos 7 días.
    $sql_constancia = $conn->prepare("
        SELECT COUNT(id_entrada) as dias_constantes
        FROM progreso_diario 
        WHERE id_usuario = ? AND fecha BETWEEN ? AND ? AND entrenamiento_completado = 1
    ");
    $sql_constancia->bind_param("iss", $id_usuario, $fecha_hace_7_dias, $fecha_registro);
    $sql_constancia->execute();
    $dias_constantes = $sql_constancia->get_result()->fetch_assoc()['dias_constantes'];
    $sql_constancia->close();

    // Nota: El progreso de hoy ya está en la tabla, por eso buscamos 7 días.
    if ($dias_constantes == 7) {
        $puntos_bono_extra += 15;
        $bonificaciones_ganadas[] = "Constancia 7 Días (+15)";
    }
    
    $puntos_totales_a_sumar = $puntos_a_otorgar + $puntos_bono_extra;

    // --- 3. ETAPA: ACUMULACIÓN DE PUNTOS Y RECOMPENSAS ---

    // A. Actualizar Puntuación Total
    $sql_puntos = $conn->prepare("
        INSERT INTO puntuacion_usuario (id_usuario, puntos_totales) 
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE puntos_totales = puntos_totales + VALUES(puntos_totales)
    ");
    $sql_puntos->bind_param("ii", $id_usuario, $puntos_totales_a_sumar);
    $sql_puntos->execute();
    $sql_puntos->close();

    // B. Obtener el nuevo total
    $sql_total = $conn->prepare("SELECT puntos_totales FROM puntuacion_usuario WHERE id_usuario = ?");
    $sql_total->bind_param("i", $id_usuario);
    $sql_total->execute();
    $nuevo_total = $sql_total->get_result()->fetch_assoc()['puntos_totales'];
    $sql_total->close();


    // C. Verificación y Entrega de Recompensas
    $sql_recompensas = $conn->query("SELECT id_recompensa, nombre, puntos_requeridos FROM recompensas ORDER BY puntos_requeridos ASC");
    $recompensa_desbloqueada = null;

    while ($recompensa = $sql_recompensas->fetch_assoc()) {
        $id_recompensa = $recompensa['id_recompensa'];
        $puntos_requeridos = $recompensa['puntos_requeridos'];

        if ($nuevo_total >= $puntos_requeridos) {
            $sql_check_reward = $conn->prepare("SELECT COUNT(*) FROM recompensas_obtenidas WHERE id_usuario = ? AND id_recompensa = ?");
            $sql_check_reward->bind_param("ii", $id_usuario, $id_recompensa);
            $sql_check_reward->execute();
            $ya_obtenida = $sql_check_reward->get_result()->fetch_row()[0];
            $sql_check_reward->close();

            if ($ya_obtenida == 0) {
                // Otorgar la recompensa
                $sql_otorgar = $conn->prepare("INSERT INTO recompensas_obtenidas (id_usuario, id_recompensa) VALUES (?, ?)");
                $sql_otorgar->bind_param("ii", $id_usuario, $id_recompensa);
                $sql_otorgar->execute();
                $sql_otorgar->close();
                $recompensa_desbloqueada = $recompensa['nombre']; // Se guarda el nombre para la notificación
            }
        }
    }

    $conn->close();

    // --- REDIRECCIÓN FINAL ---
    $mensaje_bonificaciones = urlencode(implode(", ", $bonificaciones_ganadas));
    
    if ($recompensa_desbloqueada) {
        header("Location: mi_diario.php?status=reward_unlocked&reward_name=" . urlencode($recompensa_desbloqueada) . "&points=" . $puntos_totales_a_sumar . "&bonuses=" . $mensaje_bonificaciones);
    } else {
        header("Location: mi_diario.php?status=success&points=" . $puntos_totales_a_sumar . "&bonuses=" . $mensaje_bonificaciones);
    }
    exit();

} else {
    header("Location: mi_diario.php?status=error&msg=Método de envío no válido.");
    exit();
}
?>