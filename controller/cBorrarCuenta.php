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
if (isset($_REQUEST['eliminar'])) {
    $_SESSION['paginaEnCurso']='InicioPublico';
    header("Location: indexLoginLogoff.php");
    exit;
}

/*
// Comprueba si el boton eliminar fue pulsado
if (isset($_REQUEST["eliminar"])) {
    
    // elimina el usuario de la bases de datos
    try {
        $miDB = new PDO(DSN, USER, PASS);

        $sqlSelect = <<<sql
        delete FROM T01_Usuario
        WHERE T01_CodUsuario = :codUsuario
        sql;
        $selectUsuario = $miDB->prepare($sqlSelect);
        $selectUsuario->execute([
            ':codUsuario' => $_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_CodUsuario']
        ]);

    } catch (PDOException $miExceptionPDO) {
        echo "<h3 style='margin-top:0;'>Error en la base de datos.</h3>";
        echo "<p><b>Mensaje:</b> " . $miExceptionPDO->getMessage() . "</p>";
        echo "<p><b>Código:</b> " . $miExceptionPDO->getCode() . "</p>";
        unset($miDB);
    }
    finally {
        unset($miDB);
    }
    //destruye la sesion y redirige el usuario al inicio publico
    session_destroy();
    header("Location: ../indexLoginLogoffTema5.php");
    exit;
}
*/

// Incluye la vista de la pagina
require_once $aVistas['layout'];
?>