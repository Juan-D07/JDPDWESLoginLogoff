<div class="container">
    <h3>Introduce la Nueva Contraseña </h3>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" novalidate>
        <table class="formularioUsuario">
            <tr>
                <td><label for="contrasena" >Confirmar Contraseña:</label></td>
                <td><input type="password" name="contrasena" id="contrasena" value="<?php echo!empty($_REQUEST["contrasena"]) && empty($aError["contrasena"]) ? $_REQUEST["contrasena"] : '' ?>"/></td>
                <?php echo!empty($aError["contrasena"]) ? "<td><span style='color:red;'>" . $aError['contrasena'] . "</span></td>" : '' ?>
            </tr>
            <tr>
                <td><label for="contrasena" >Nueva Contraseña:</label></td>
                <td><input type="password" name="nuevacontrasena" id="nuevacontrasena" value="<?php echo!empty($_REQUEST["nuevacontrasena"]) && empty($aError["nuevacontrasena"]) ? $_REQUEST["nuevacontrasena"] : '' ?>"/></td>
                <?php echo!empty($aError["nuevacontrasena"]) ? "<td><span style='color:red;'>" . $aError['nuevacontrasena'] . "</span></td>" : '<td><td/>' ?>
            </tr>
            <tr>
                <td><label for="segundaContrasena" >Reescribir Nueva Contraseña:</label></td>
                <td><input type="password" name="segundaContrasena" id="segundaContrasena" value="<?php echo!empty($_REQUEST["segundaContrasena"]) && empty($aError["contrasena"]) ? $_REQUEST["segundaContrasena"] : '' ?>"/></td>
            </tr>
        </table>
        <br/>
        <input type="submit" name="cambiarContrasena" id="cambiarContrasena" value="Cambiar Contraseña"/>
        <input type="submit" name="cancelar" id="cancelar" value="Cancelar"/>
        <br/>
    </form> 
</div>