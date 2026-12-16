<?php
// comprueba si el boton cancelar fue pulsado
if (isset($_REQUEST['cancelar'])) {
     $_SESSION['paginaEnCurso']='inicioPublico';
    header("Location: indexLoginLogoff.php");
    exit;
}

//temporal
if (isset($_REQUEST['crearUsuario'])) {
    $_SESSION['paginaEnCurso']='inicioPrivado';
    header("Location: indexLoginLogoff.php");
    exit;
}

/*
//Inicializacion de variables
$entradaOK = true; // Variable que nos indica que todo va bien
//Array donde recogemos los mensajes de error
$aError = [
    'usuario' => "",
    'contrasena' => "",
    'descripcion' => ""];

// Comprueba si el boton crear fue pulsado
if (isset($_REQUEST["crearUsuario"])) {
    // Validacion de entrada Entrada
    $aError["usuario"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["usuario"], 100, 1, 1);
    // utilizar para la creacion de la contrasena, no la validacion
    $aError["contrasena"] = validacionFormularios::validarPassword($_REQUEST["contrasena"], 32, 4, 2, 1);
    $aError["descripcion"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["descripcion"], 100, 1,1);

    // comprobar si las dos contrasena son iguales
    $aError["contrasena"]= $_REQUEST["contrasena"]===$_REQUEST["segundaContrasena"]?$aError["contrasena"]:"Error al crear la cuenta, las contrasenas no son iguales";
    
    foreach ($aError as $value) {
        if (!empty($value)) {
            $entradaOK = false;
        }
    }
    
    // comprobar que el nombre del usuario no exista en la bases de datos
    try {

        $miDB = new PDO(DSN, USER, PASS);

        $sqlSelect = <<<sql
        SELECT * FROM T01_Usuario
        WHERE T01_CodUsuario = :codUsuario
        sql;
        $selectUsuario = $miDB->prepare($sqlSelect);
        // trim elimina espacios antes y despues del texto, saneamiento de datos
        $selectUsuario->execute([
            ':codUsuario' => $_REQUEST["usuario"]
        ]);

        if ($selectUsuario->rowCount() != 0) {
            $entradaOK = false;
            $aError['usuario'] = "Error al crear la cuenta, ya existe un usuario con el mismo nombre";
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
    //Inicia la sesion
    session_start();
    
    //insertamos los datos del usuario
    $insertarUsuario = $miDB->prepare(
            "INSERT INTO T01_Usuario VALUES (:usuario, SHA2(:contrasena, 256), :descripcion, 1, now(), 'usuario')"
    );
    $insertarUsuario->execute([':usuario' => $_REQUEST["usuario"],
        ':contrasena' => $_REQUEST["usuario"].$_REQUEST["contrasena"],
        ':descripcion' => $_REQUEST["descripcion"]
        ]);
    
    //volvemos a ejecutar el select del usuario para recoger sus datos y anadirlos a la sesion
    $selectUsuario->execute([
        ':codUsuario' => $_REQUEST["usuario"]
    ]);

    //recogemos usuario
    $aUsuario=$selectUsuario->fetch();
    // Guardamos en la sesion los datos requeridos para la vista privada
    $_SESSION['usuarioJDPDWESLoginLogoffTema5'] = $aUsuario;

    // Cerramos conexion y redirigimos al area privada
    unset($miDB);
    header("Location: ./inicioPrivado.php");
    exit;
}
//Cerramos conexion si la entrada es false
unset($miDB);

// Mostrar Login
*/

// Incluye la vista de la pagina
require_once $aVistas['layout'];
?> 
