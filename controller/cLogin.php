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

//temporal
if (isset($_REQUEST['login'])) {
    $_SESSION['paginaEnCurso']='inicioPrivado';
    header("Location: indexLoginLogoff.php");
    exit;
}
//Inicializacion de variables
/*
$entradaOK = true; // Variable que nos indica que todo va bien
//Array donde recogemos los mensajes de error
$aError = [
    'usuario' => "",
    'contrasena' => ""];

// Comprueba si el boton login fue pulsado
if (isset($_REQUEST["login"])) {
    // Validar Entrada
    $aError["usuario"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["usuario"], 1000, 1, 1);
    // utilizar para la creacion de la contrasena, no la validacion
    //$aError["contrasena"] = validacionFormularios::validarPassword($passwd, $maximo, $minimo, $tipo, $obligatorio);
    $aError["contrasena"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["contrasena"], 1000, 1, 1);

    foreach ($aError as $value) {
        if (!empty($value)) {
            $entradaOK = false;
        }
    }
    try {

        $miDB = new PDO(DSN, USER, PASS);

        $sqlSelect = <<<sql
        SELECT * FROM T01_Usuario
        WHERE T01_CodUsuario = :codUsuario and T01_Password = SHA2(:contrasena,256)
        sql;
        $selectUsuarioContrasena = $miDB->prepare($sqlSelect);
        $selectUsuarioContrasena->execute([
            ':codUsuario' => $_REQUEST["usuario"],
            ':contrasena' => $_REQUEST["usuario"].$_REQUEST["contrasena"]
        ]);

        if ($selectUsuarioContrasena->rowCount() != 1) {
            $entradaOK = false;
            $aError['contrasena'] = "Error al iniciar la sesion, usuario o contraseña incorrectos.";
        }
    } catch (PDOException $miExceptionPDO) {

        echo "<h3 style='margin-top:0;'>Error en la base de datos.</h3>";
        echo "<p><b>Mensaje:</b> " . $miExceptionPDO->getMessage() . "</p>";
        echo "<p><b>Código:</b> " . $miExceptionPDO->getCode() . "</p>";
        unset($miDB);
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
    $actualizarUsuario = $miDB->prepare(
            "UPDATE T01_Usuario 
             SET T01_NumConexiones = T01_NumConexiones + 1, 
                 T01_FechaHoraUltimaConexion = NOW() 
             WHERE T01_CodUsuario = :usuarioUpdate"
    );
    $actualizarUsuario->execute([':usuarioUpdate' => $_REQUEST["usuario"]]);

    //creamos el objeto usuario
    $aUsuario=$selectUsuarioContrasena->fetch(PDO::FETCH_ASSOC);
    // Guardamos en la sesion los datos requeridos para la vista privada
    $_SESSION['usuarioJDPDWESLoginLogoffTema5'] = $aUsuario;


    // Cerramos conexion y redirigimos al area privada
    unset($miDB);
    header("Location: ./inicioPrivado.php");
    exit;
}
//Cerramos conexion si la entrada es false
unset($miDB);
*/

// Incluye la vista de la pagina
require_once $aVistas['layout'];
