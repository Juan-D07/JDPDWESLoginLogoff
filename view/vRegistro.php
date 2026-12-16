<div class="container">

    <h3>Registrate </h3>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" novalidate>
        <table class="formularioUsuario">
            <tr>
                <td><label for="usuario" >Usuario:</label></td>
                <td><input type="text" name="usuario" id="usuario" value="<?php echo!empty($_REQUEST["usuario"]) && empty($aError["usuario"]) ? $_REQUEST["usuario"] : '' ?>"/></td>
                <?php echo!empty($aError["usuario"]) ? "<td><span style='color:red;'>" . $aError['usuario'] . "</span></td>" : '<td></td>' ?>
            </tr>
            <tr>
                <td><label for="contrasena" >Contraseña:</label></td>
                <td><input type="password" name="contrasena" id="contrasena" value="<?php echo!empty($_REQUEST["contrasena"]) && empty($aError["contrasena"]) ? $_REQUEST["contrasena"] : '' ?>"/></td>
                <?php echo!empty($aError["contrasena"]) ? "<td><span style='color:red;'>" . $aError['contrasena'] . "</span></td>" : '' ?>
            </tr>
            <tr>
                <td><label for="segundaContrasena" >Reescribir Contraseña:</label></td>
                <td><input type="password" name="segundaContrasena" id="segundaContrasena" value="<?php echo!empty($_REQUEST["segundaContrasena"]) && empty($aError["contrasena"]) ? $_REQUEST["segundaContrasena"] : '' ?>"/></td>
            </tr>
            <tr>
                <td><label for="contrasena" >Descripcion:</label></td>
                <td><input type="text" name="descripcion" id="descripcion" value="<?php echo!empty($_REQUEST["descripcion"]) ? $_REQUEST["descripcion"] : '' ?>"/></td>
                <?php echo!empty($aError["descripcion"]) ? "<td><span style='color:red;'>" . $aError['descripcion'] . "</span></td>" : '' ?>
            </tr>
        </table>
        <br/>
        <input type="submit" name="crearUsuario" id="crearUsuario" value="Crear Usuario"/>
        <input type="submit" name="cancelar" id="cancelar" value="Cancelar"/>
        <br/>
    </form> 


</div>