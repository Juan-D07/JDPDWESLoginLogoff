
<?php
// Si la cookie no fue elegida, la inicilizamos
if (!isset($_COOKIE['cookieIdioma'])) {
    setcookie("cookieIdioma", "es", strtotime("+1 week"));
    // Recargamos la pagina para que $_COOKIE ya tenga el idioma nuevo
    header("Location: ". $_SERVER['PHP_SELF']);
    exit;
}
//si el usuario cambia de idioma a uno no saleccionado 
if (isset($_REQUEST['idioma'])&&$_COOKIE['cookieIdioma']!=$_REQUEST['idioma']) {
    setcookie("cookieIdioma", $_REQUEST['idioma'], strtotime("+1 week"));
    // Recargamos la pagina para que $_COOKIE ya tenga el idioma nuevo y se marque su bandera
    header("Location: ". $_SERVER['PHP_SELF']);
    exit;
}

// comprueba si el boton iniciar sesion fue pulsado
if (isset($_REQUEST['iniciarSesion'])) {
    $_SESSION['paginaEnCurso']='login';
    header("Location: indexLoginLogoff.php");
    exit;
}

// comprueba si el boton registrarse fue pulsado
if (isset($_REQUEST['registrarse'])) {
    $_SESSION['paginaEnCurso']='registro';
    header("Location: indexLoginLogoff.php");
    exit;
}

require_once $aVistas['layout'];
?>