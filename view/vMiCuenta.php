<div class="container">
    <h3>Datos del Usuario </h3>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" novalidate>
        <table class="formularioUsuario">
            <tr>
                <td><label for="usuario" >Usuario:</label></td>
                <td><input type="text" name="usuario" id="usuario" value="<?php echo $_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_CodUsuario'] ?>" readonly/></td>
            </tr>
            <tr>
                <td><label for="usuario" >Perfil:</label></td>
                <td><input type="text" name="perfil" id="perfil" value="<?php echo $_SESSION['usuarioJDPDWESLoginLogoffTema5']['T01_Perfil'] ?>" readonly/></td>
            </tr>
            <tr>
                <td><label for="contrasena" >Descripcion:</label></td>
                <td><input type="text" name="descripcion" id="descripcion" value="<?php echo empty($aError["descripcion"]) ? "$sDescripcionMostrar" : '' ?>"/></td>
                <?php echo!empty($aError["descripcion"]) ? "<td><span style='color:red;'>" . $aError['descripcion'] . "</span></td>" : '<td></td>' ?>
            </tr>
        </table>
        <br/>
        <input type="submit" name="aplicarCambios" id="aplicarCambios" class="botonLargo" value="Aplicar Cambios"/>
        <input type="submit" name="eliminarCuenta" id="eliminarCuenta" class="botonLargo" value="Eliminar Cuenta"/>
        <input type="submit" name="cambiarPassword" id="cambiarPassword" class="botonLargo" value="Cambiar Contraseña"/>
        <input type="submit" name="cancelar" id="cancelar" value="Cancelar"/>
        <br/>
    </form> 
</div>