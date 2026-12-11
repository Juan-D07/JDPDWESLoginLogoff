<?php

// Configuracion de la aplicacion
require_once 'config/confAPP.php';
require_once 'config/configDBPDO.php';

//iniciar o reanudar sesion
session_start();

// si es primera vez que entras a la aplicacion
if(!isset($_SESSION['paginaEnCurso'])){
    $_SESSION['paginaEnCurso']='inicioPublico';
}

// redirigir usuaruis al controlador
require_once $aControladores[$_SESSION['paginaEnCurso']];

?>