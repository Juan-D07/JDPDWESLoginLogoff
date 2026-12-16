<?php

// comprueba si el boton cerrar sesion fue pulsado
if (isset($_REQUEST['cerrarSesion'])) {
    session_destroy();
    $_SESSION['paginaEnCurso']='inicioPrivado';
    header("Location: indexLoginLogoff.php");
    exit;
}
// comprueba si el boton editar perfil fue pulsado
if (isset($_REQUEST['editarPerfil'])) {
    $_SESSION['paginaEnCurso']='miCuenta';
    header("Location: indexLoginLogoff.php");
    exit;
}
// comprueba si el boton entrar detalle fue pulsado
if (isset($_REQUEST['entrarDetalle'])) {
    $_SESSION['paginaEnCurso']='detalle';
    header("Location: indexLoginLogoff.php");
    exit;
}

//cambiar pagina en base del idioma
if ($_COOKIE['cookieIdioma']==="es"){
    $scadenaBienvenida="Bienvenido ".$_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_DescUsuario']." al Accesso Privado";
}elseif($_COOKIE['cookieIdioma']==="en"){
    $scadenaBienvenida="Welcome ".$_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_DescUsuario']." to the Private Access";
}
else{
    $scadenaBienvenida="Bienvedihio ".$_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_DescUsuario']." al Accehio Privadihio";
}

// Incluye la vista de la pagina
require_once $aVistas['layout'];
?>