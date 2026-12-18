
<div class="container">

    <h3>Inicia session </h3>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" novalidate>

        <label for="usuario" >Usuario:</label>
        <input type="text" name="usuario" id="usuario" value="<?php echo!empty($_REQUEST["usuario"]) ? $_REQUEST["usuario"] : '' ?>"/>
        <?php echo!empty($aError["usuario"]) ? "<span style='color:red;'>" . $aError['usuario'] . "</span>" : '' ?>
        <br/><br/>

        <label for="contrasena" >Contraseña:</label>
        <input type="password" name="contrasena" id="contrasena" value="<?php echo!empty($_REQUEST["contrasena"]) ? $_REQUEST["contrasena"] : '' ?>"/>
        <?php echo!empty($aError["contrasena"]) ? "<span style='color:red;'>" . $aError['contrasena'] . "</span>" : '';
              echo!empty($aError["usuarioContrasena"]) ? "<br/><br/><span style='color:red;'>" . $aError['usuarioContrasena'] . "</span>" : ''; ?>
        <br/>
        <input type="submit" name="login" id="login" value="Log in"/>
        <input type="submit" name="cancelar" id="cancelar" value="Cancelar"/>
        <br/>
    </form> 
</div>