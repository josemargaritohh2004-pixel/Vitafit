<?php
// progreso_fisico_procesar.php
include("conexion.php");
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: iniciar_sesion.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$fecha_registro = date("Y-m-d");
$fecha_inicio_mes = date('Y-m-01');
$recalculo_meta = false; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 0. Validar y Sanitizar Entradas
    $peso_kg = (float)($_POST['peso_kg'] ?? 0);
    $altura_cm = (int)($_POST['altura_cm'] ?? 0);
    $cintura_cm = empty($_POST['cintura_cm']) ? NULL : (float)$_POST['cintura_cm'];
    $peso_meta = (float)($_POST['peso_meta'] ?? 0); 

    if ($peso_kg <= 0 || $altura_cm <= 0) {
        $conn->close();
        header("Location: progreso_fisico.php?status=error&msg=Peso y altura deben ser valores válidos.");
        exit();
    }

    // 0.1. Verificar si ya registró hoy
    $sql_check = $conn->prepare("SELECT COUNT(*) FROM progreso_fisico WHERE id_usuario = ? AND fecha = ?");
    $sql_check->bind_param("is", $id_usuario, $fecha_registro);
    $sql_check->execute();
    $resultado_check = $sql_check->get_result()->fetch_row();
    $sql_check->close();

    if ($resultado_check[0] > 0) {
        $conn->close();
        header("Location: progreso_fisico.php?status=error&msg=Ya has registrado tu progreso físico el día de hoy.");
        exit();
    }
    
    // 1. Cálculo de IMC
    $altura_m = $altura_cm / 100;
    $imc = $peso_kg / ($altura_m * $altura_m);
    
    // --- 2. ETAPA: CÁLCULO DE PUNTOS ---
    $puntos_a_otorgar = 3; 
    $bonificaciones_ganadas = ["Registro Físico (+3)"]; 

    // 3. Gestión de la Meta Mensual (Registro o Verificación)
    $meta_actual = null;
    $sql_meta = $conn->prepare("SELECT id_meta, peso_inicial, peso_meta, meta_alcanzada FROM metas_peso_mensual WHERE id_usuario = ? AND fecha_inicio_mes = ?");
    $sql_meta->bind_param("is", $id_usuario, $fecha_inicio_mes);
    $sql_meta->execute();
    $resultado_meta = $sql_meta->get_result();
    if ($fila_meta = $resultado_meta->fetch_assoc()) {
        $meta_actual = $fila_meta;
    }
    $sql_meta->close();

    // A. Si no hay meta mensual, se establece
    if (!$meta_actual && $peso_meta > 0) {
        
        $diferencia_de_peso = abs($peso_meta - $peso_kg);
        $limite_seguro_kg = 6.0; // Límite de seguridad para el cambio de peso mensual

        // **VALIDACIÓN DE SEGURIDAD CONTRA METAS AGRESIVAS**
        if ($diferencia_de_peso > $limite_seguro_kg) {
            $conn->close();
            // Esta es la única forma en que el usuario ve la advertencia, al intentar guardarla.
            header("Location: progreso_fisico.php?status=error&msg=Meta demasiado agresiva. El cambio de peso mensual recomendado es de un máximo de " . number_format($limite_seguro_kg, 1) . " kg para mantener tu salud. Por favor, establece una meta más gradual.");
            exit();
        }
        // **FIN DE LA VALIDACIÓN**

        // Se establece la meta con el peso actual como peso inicial
        $sql_insert_meta = $conn->prepare("INSERT INTO metas_peso_mensual (id_usuario, fecha_inicio_mes, peso_inicial, peso_meta) VALUES (?, ?, ?, ?)");
        $sql_insert_meta->bind_param("isdd", $id_usuario, $fecha_inicio_mes, $peso_kg, $peso_meta);
        $sql_insert_meta->execute();
        $sql_insert_meta->close();
        $bonificaciones_ganadas[] = "Meta Mensual Establecida (+0)";
        $recalculo_meta = true; 
        
        // Se re-obtiene la meta recién creada
        $sql_meta_nueva = $conn->prepare("SELECT id_meta, peso_inicial, peso_meta, meta_alcanzada FROM metas_peso_mensual WHERE id_usuario = ? AND fecha_inicio_mes = ?");
        $sql_meta_nueva->bind_param("is", $id_usuario, $fecha_inicio_mes);
        $sql_meta_nueva->execute();
        $meta_actual = $sql_meta_nueva->get_result()->fetch_assoc();
        $sql_meta_nueva->close();

    } elseif ($meta_actual) {
        $recalculo_meta = true;
    }


    // --- 4. GUARDAR ENTRADA EN `progreso_fisico` ---
    
    // Preparación dinámica del statement para manejar el valor NULL en cintura_cm
    if ($cintura_cm === NULL) {
        $stmt_progreso = $conn->prepare("INSERT INTO progreso_fisico (id_usuario, fecha, peso_kg, altura_cm, imc, cintura_cm, puntos_ganados) VALUES (?, ?, ?, ?, ?, NULL, ?)");
        $stmt_progreso->bind_param("isddi", $id_usuario, $fecha_registro, $peso_kg, $altura_cm, $imc, $puntos_a_otorgar);
    } else {
        $stmt_progreso = $conn->prepare("INSERT INTO progreso_fisico (id_usuario, fecha, peso_kg, altura_cm, imc, cintura_cm, puntos_ganados) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt_progreso->bind_param("isdddsi", $id_usuario, $fecha_registro, $peso_kg, $altura_cm, $imc, $cintura_cm, $puntos_a_otorgar);
    }
    
    if (!$stmt_progreso->execute()) {
        $conn->close();
        header("Location: progreso_fisico.php?status=error&msg=Error al guardar progreso físico. Intenta de nuevo.");
        exit();
    }
    $stmt_progreso->close();
    
    // 5. Verificación de Meta Mensual
    $meta_cumplida = false;
    
    if ($recalculo_meta && $meta_actual && $meta_actual['meta_alcanzada'] == 0) {
        $peso_inicial = $meta_actual['peso_inicial'];
        $peso_meta_mensual = $meta_actual['peso_meta'];

        $meta_perder_cumplida = $peso_meta_mensual < $peso_inicial && $peso_kg <= $peso_meta_mensual;
        $meta_ganar_cumplida = $peso_meta_mensual > $peso_inicial && $peso_kg >= $peso_meta_mensual;

        if ($meta_perder_cumplida || $meta_ganar_cumplida) {
            
            $puntos_a_otorgar += 100; 
            $meta_cumplida = true;

            $sql_update_meta = $conn->prepare("UPDATE metas_peso_mensual SET meta_alcanzada = 1 WHERE id_meta = ?");
            $sql_update_meta->bind_param("i", $meta_actual['id_meta']);
            $sql_update_meta->execute();
            $sql_update_meta->close();
            
            $bonificaciones_ganadas[] = "Meta Mensual Cumplida (+20)";
        }
    }
    
    // --- 6. ETAPA: ACUMULACIÓN DE PUNTOS ---

    // A. Actualizar Puntuación Total
    $sql_puntos = $conn->prepare("
        INSERT INTO puntuacion_usuario (id_usuario, puntos_totales) 
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE puntos_totales = puntos_totales + VALUES(puntos_totales)
    ");
    $sql_puntos->bind_param("ii", $id_usuario, $puntos_a_otorgar);
    $sql_puntos->execute();
    $sql_puntos->close();

    $conn->close();

    // --- REDIRECCIÓN FINAL ---
    $mensaje_bonificaciones = urlencode(implode(", ", $bonificaciones_ganadas));
    
    if ($meta_cumplida) {
        header("Location: progreso_fisico.php?status=meta_cumplida&points=" . $puntos_a_otorgar . "&bonuses=" . $mensaje_bonificaciones);
    } else {
        header("Location: progreso_fisico.php?status=success&points=" . $puntos_a_otorgar . "&bonuses=" . $mensaje_bonificaciones);
    }
    exit();

} else {
    header("Location: progreso_fisico.php?status=error&msg=Método de envío no válido.");
    exit();
}
?>