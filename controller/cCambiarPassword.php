<?php
/*
// Si el usuario no ha iniciado la sesion, lo redirigimos al login
if (!isset($_SESSION['usuarioJDPDWESLoginLogoffTema5'])) {
    header("Location: ./login.php");
    exit;
}
*/


// comprueba si el boton cancelar fue pulsado
if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaEnCurso']='miCuenta';
    header("Location: indexLoginLogoff.php");
    exit;
}

// temporal
if (isset($_REQUEST['cambiarContrasena'])) {
    $_SESSION['paginaEnCurso']='miCuenta';
    header("Location: indexLoginLogoff.php");
    exit;
}


/*
//Inicializacion de variables
$entradaOK = true; // Variable que nos indica que todo va bien
//Array donde recogemos los mensajes de error
$aError = [
    'contrasena' => "",
    'nuevacontrasena' =>""];

// Comprueba si el boton cambiar fue pulsado
if (isset($_REQUEST["cambiarContrasena"])) {
    // Validacion de entrada Entrada
    $aError["contrasena"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["contrasena"], 100, 1, 1);
    // utilizar para la creacion de la contrasena
    $aError["nuevacontrasena"] = validacionFormularios::validarPassword($_REQUEST["nuevacontrasena"], 32, 4, 2, 1);

    // comprobar si las dos contrasena son iguales
    $aError["nuevacontrasena"]= $_REQUEST["nuevacontrasena"]===$_REQUEST["segundaContrasena"]?$aError["nuevacontrasena"]:"Error, las contraseñas no son iguales";
    
     // comprobar que la nueva contrasena sea diferente a la anterior
    $aError["nuevacontrasena"]= $_REQUEST["nuevacontrasena"]===$_REQUEST["contrasena"]?"Error, las nueva contraseña no puede ser igual a la anterior":$aError["nuevacontrasena"];
    
    foreach ($aError as $value) {
        if (!empty($value)) {
            $entradaOK = false;
        }
    }
    
    try {
        $miDB = new PDO(DSN, USER, PASS);
        $sqlSelectContrasena = <<<sql
        SELECT * FROM T01_Usuario
        WHERE T01_Password = SHA2(:contrasena,256)
        sql;
        $selectUsuarioContrasena = $miDB->prepare($sqlSelectContrasena);
        // trim elimina espacios antes y despues del texto, saneamiento de datos
        $selectUsuarioContrasena->execute([
            ':contrasena' => $_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_CodUsuario'].trim($_REQUEST["contrasena"])
        ]);
        if($selectUsuarioContrasena->rowCount() != 1){
            $aError["contrasena"]="Error, la contraseña incorrecta";
            $entradaOK = false;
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
if ($entradaOK) {
        $sqlUpdate = <<<sql
        UPDATE T01_Usuario 
        SET T01_Password = SHA2(:contrasenaNuevo,256)
        WHERE T01_CodUsuario = :usuario
        sql;


    //actualizamos la contrasena del usuario
    $actualizarContrasena = $miDB->prepare($sqlUpdate);
    $actualizarContrasena->execute([
        ':contrasenaNuevo' => $_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_CodUsuario'].trim($_REQUEST["nuevacontrasena"]),
        ':usuario' => $_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_CodUsuario']]);

    //Nuevo select del usuario para recoger sus nuevos datos y anadirlos a la sesion
    $sqlSelect = <<<sql
       SELECT * FROM T01_Usuario
       WHERE T01_CodUsuario = :codUsuario
       sql;
    $selectUsuario = $miDB->prepare($sqlSelect);
    $selectUsuario->execute([
        ':codUsuario' => $_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_CodUsuario']]);

    //recogemos usuario
    $aUsuario=$selectUsuario->fetch(PDO::FETCH_ASSOC);
    // Guardamos en la sesion los datos requeridos para la vista privada
    $_SESSION['usuarioJDPDWESLoginLogoffTema5'] = $aUsuario;

    // Cerramos conexion y redirigimos al area privada
    unset($miDB);
    header("Location: ./editarPerfil.php");
    exit;
}
//Cerramos conexion si la entrada es false
unset($miDB);

 */

// Incluye la vista de la pagina
require_once $aVistas['layout'];
?>

