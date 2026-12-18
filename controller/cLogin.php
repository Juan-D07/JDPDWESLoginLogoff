<?php
// comrpueba si el usuario ya tiene una sesion abierta
if (isset($_SESSION['usuarioJDPDWESLoginLogoffTema5'])) {
    $_SESSION['paginaEnCurso']='inicioPrivado';
    header("Location: indexLoginLogoff.php");
    exit;
}

// comprueba si el boton cancelar fue pulsado
if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaEnCurso']='inicioPublico';
    header("Location: indexLoginLogoff.php");
    exit;
}

//Inicializacion de variables

$entradaOK = true; // Variable que nos indica que todo va bien
//Array donde recogemos los mensajes de error
$aError = [
    'usuario' => "",
    'contrasena' => "",
    'usuarioContrasena' => ""];

// Comprueba si el boton login fue pulsado
if (isset($_REQUEST["login"])) {
    // Validar Entrada
    $aError["usuario"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["usuario"], 1000, 1, 1);
    $aError["contrasena"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["contrasena"], 1000, 1, 1);
    //validar que el usuario existe, y en caso que si se crea un usuario en la sesion
    $aError["usuarioContrasena"] = UsuarioPDO::validarUsuario($_REQUEST["usuario"],$_REQUEST["contrasena"]);

    foreach ($aError as $value) {
        if (!empty($value)) {
            $entradaOK = false;
        }
    }
}
// El formulario no se ha enviado nunca
else {
    $entradaOK = false;
}
// si los datos estan bien,
// comprueba si el usuario existe en la base de datos
if ($entradaOK) {
    
    //actualizamos los datos del usuario
    //UsuarioPDO::modificarUsuario();

    //redirigir el usuario al indice privado
    $_SESSION['paginaEnCurso']='inicioPrivado';
    header("Location: indexLoginLogoff.php");
    exit;
}


// Incluye la vista de la pagina
require_once $aVistas['layout'];
