<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Configuracion de la aplicacion
require_once 'config/confAPP.php';
require_once 'config/configDBPDO.php';
require_once 'core/libreriaValidacion.php';
require_once 'model/UsuarioPDO.php';
require_once 'model/DBPDO.php';
require_once 'model/Usuario.php';

//iniciar o reanudar sesion
session_start();

// si es primera vez que entras a la aplicacion
if(!isset($_SESSION['paginaEnCurso'])){
    $_SESSION['paginaEnCurso']='inicioPublico';
}

// redirigir usuaruis al controlador
require_once $aControladores[$_SESSION['paginaEnCurso']];

?>