<div class="container detalle">
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
        <input type="submit" name="volver" id="volver" value="Volver"/>
    </form> 
    <h3> Mostrar Variables superglobales</h3>

    <?php
    $aSuperglobales = [
        '$_SESSION' => $_SESSION,
        '$_COOKIE' => $_COOKIE,
        '$_SERVER' => $_SERVER,
        '$_REQUEST' => $_REQUEST,
        '$_GET' => $_GET,
        '$_POST' => $_POST,
        '$_FILES' => $_FILES,
        '$_ENV' => $_ENV
    ];

    // Recorrido del array
    foreach ($aSuperglobales as $nombreSuperglobal => $arraySuperglobal) {
        echo "<h3 class='superGlobal'>$nombreSuperglobal</h3>";

        if (!empty($arraySuperglobal)) {
            echo "<ul>";

            foreach ($arraySuperglobal as $nombre => $contenido) {
                if (is_array($contenido)) {
                    $contenido = "<pre>" . print_r($contenido, true) . "</pre>";
                }
                else if($contenido instanceof Usuario ){
                    
                    echo "<li><span style='color:blue;font-weight:bold'> Codigo de Usuario: </span>". $contenido->getCodUsuario() ."</li>";
                    echo "<li><span style='color:blue;font-weight:bold'> Descripcion: </span>". $contenido->getDescUsuario() ."</li>";
                    echo "<li><span style='color:blue;font-weight:bold'> Numero de Conexiones: </span>". $contenido->getNumAccesos() ."</li>";
                    echo "<li><span style='color:blue;font-weight:bold'> Fecha de ultima Conexion: </span>". $contenido->getFechaHoraUltimaConexion()->format('Y-m-d H:i:s') ."</li>";
                    echo "<li><span style='color:blue;font-weight:bold'> Fecha de ultima Conexion Anterior: </span>". $contenido->getFechaHoraUltimaConexionAnterior() ."</li>";
                    echo "<li><span style='color:blue;font-weight:bold'> Perfil: </span>". $contenido->getPerfil() ."</li>";
                }
                else{
                    echo "<li><span style='color:blue;font-weight:bold'>$nombre : </span> $contenido</li>";
                }
            }
            echo "</ul>";
        } else {
            echo "<div class='vacio'>La variable $nombreSuperglobal esta vacia en este momento.</div>";
        }
    }

    phpinfo();
    ?>
</div>