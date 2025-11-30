<?php
session_start();
session_unset();
session_destroy();

// Evitar que el navegador muestre la sesión anterior al retroceder
header("Cache-Control: no-cache, no-store, must-revalidate"); 
header("Pragma: no-cache"); 
header("Expires: 0");

header("Location: index.php");
exit();
?>
