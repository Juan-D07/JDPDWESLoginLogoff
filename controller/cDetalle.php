<?php

// comprueba si el boton volver fue pulsado
if (isset($_REQUEST['volver'])) {
    $_SESSION['paginaEnCurso']='inicioPrivado';
    header("Location: indexLoginLogoff.php");
    exit;
}

// Incluye la vista de la pagina
require_once $aVistas['layout'];