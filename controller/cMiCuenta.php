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
    $_SESSION['paginaEnCurso']='inicioPrivado';
    header("Location: indexLoginLogoff.php");
    exit;
}


  

// comprueba si el boton eliminar fue pulsado
if (isset($_REQUEST['eliminarCuenta'])) {
    $_SESSION['paginaEnCurso']='borrarCuenta';
    header("Location: indexLoginLogoff.php");
    exit;

}

// comprueba si el boton eliminar fue pulsado
if (isset($_REQUEST['cambiarPassword'])) {
    $_SESSION['paginaEnCurso']='cambiarPassword';
    header("Location: indexLoginLogoff.php");
    exit;
}


// temporal
if (isset($_REQUEST['aplicarCambios'])) {
    $_SESSION['paginaEnCurso']='inicioPrivado';
    header("Location: indexLoginLogoff.php");
    exit;
}
/*

//Inicializacion de variables
//Array donde recogemos los mensajes de error
$aError = [
    'descripcion' => ""];

// declaramos los valores que se veran en la pantalla   
$sDescripcionMostrar= empty($_REQUEST["descripcion"])?$_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_DescUsuario']:$_REQUEST["descripcion"];  
// Comprueba si el boton aplicar cambios fue pulsado
if (isset($_REQUEST["aplicarCambios"])) {
    $entradaOK = true; // Variable que nos indica que todo va bien
    // Validacion de entrada Entrada
    $aError["descripcion"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["descripcion"], 100, 1,1);

    foreach ($aError as $value) {
        if (!empty($value)) {
            $entradaOK = false;
        }
    }
    
    // si los datos estan bien,
    if ($entradaOK) {
        
        try {
            $miDB = new PDO(DSN, USER, PASS);

            $sqlUpdate = <<<sql
                UPDATE T01_Usuario 
                SET T01_DescUsuario = :descripcionNuevo
                WHERE T01_CodUsuario = :usuario
                sql;


            //actualizamos los datos del usuario
            $actualizarUsuario = $miDB->prepare($sqlUpdate);
            $actualizarUsuario->execute([
                ':descripcionNuevo' => $_REQUEST["descripcion"],
                ':usuario' => $_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_CodUsuario']]);

            //ejecutamos un select del usuario para recoger sus datos y anadirlos a la sesion
            $sqlSelect = "SELECT * FROM T01_Usuario WHERE T01_CodUsuario = :codUsuario";
            $selectUsuario = $miDB->prepare($sqlSelect);
            
            $selectUsuario->execute([
                ':codUsuario' => $_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_CodUsuario']
            ]);

            //recogemos usuario
            $aUsuario=$selectUsuario->fetch(PDO::FETCH_ASSOC);
            // Guardamos en la sesion los datos requeridos para la vista privada
            $_SESSION['usuarioJDPDWESLoginLogoffTema5'] = $aUsuario;
        } catch (PDOException $miExceptionPDO) {
            echo "<h3 style='margin-top:0;'>Error en la base de datos.</h3>";
            echo "<p><b>Mensaje:</b> " . $miExceptionPDO->getMessage() . "</p>";
            echo "<p><b>Código:</b> " . $miExceptionPDO->getCode() . "</p>";
            
        } finally {
            //cerramos la conexion
            unset($miDB);
        }

        //redirigimos al area privada
        header("Location: ./inicioPrivado.php");
        exit;
    }
}
*/

// Incluye la vista de la pagina
require_once $aVistas['layout'];
?> 
