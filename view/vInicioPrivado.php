<div class="container">

    <h3> <?php echo $scadenaBienvenida; ?> </h3>

    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
        <input type="submit" name="entrarDetalle" id="entrarDetalle" class="botonLargo" value="Entrar Detalle"/>                
        <input type="submit" name="cerrarSesion" id="cerrarSesion" class="botonLargo" value="Cerrar Sesion"/>
        <!--<input type="submit" name="editarPerfil" id="editarPerfil" class="botonLargo" value="Editar Perfil"/>-->
    </form> 

</div>