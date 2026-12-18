<?php
require_once 'model/UsuarioDB.php';

class UsuarioPDO implements UsuarioDB{
        
    #[\Override]
    public static function validarUsuario(string $codUsuario, string $password): string {
        $sqlSelect = <<<sql
        SELECT * FROM T01_Usuario
        WHERE T01_CodUsuario = :codUsuario and T01_Password = SHA2(:contrasena,256)
        sql;
        $selectUsuarioPassword=DBPDO::ejecutarConsulta($sqlSelect, [
            ':codUsuario' => $codUsuario,
            ':contrasena' => $codUsuario.$password
        ]);
        if ($selectUsuarioPassword->rowCount() != 1) {
            return "Error al iniciar la sesion, usuario o contraseña incorrectos.";
        }
        $oFechaHoraActual=new DateTime();
        $aUsuario=$selectUsuarioPassword->fetch(PDO::FETCH_ASSOC);
        $oUsuario = new Usuario($aUsuario["T01_CodUsuario"],
                $aUsuario["T01_Password"],
                $aUsuario["T01_DescUsuario"],
                $aUsuario["T01_NumConexiones"]+1,
                $oFechaHoraActual,
                $aUsuario["T01_FechaHoraUltimaConexion"],
                $aUsuario["T01_Perfil"]);
        
        $_SESSION['usuarioJDPDWESLoginLogoff'] = $oUsuario;
        return "";
   }
    
    public static function altaUsuario(){
        
    }
    
    public static function modificarUsuario(){
        $sqlUpdate = <<<sql
            UPDATE T01_Usuario
            SET T01_DescUsuario = :descUsuario, 
                T01_NumConexiones = :numConexiones,
                T01_FechaHoraUltimaConexion = :fechaUltimaConexion
            WHERE T01_CodUsuario = :codUsuario"
        sql;
        
        DBPDO::ejecutarConsulta($sqlUpdate, [
            ':descUsuario'=>$_SESSION['usuarioJDPDWESLoginLogoff']->getDescUsuario(),
            ':numConexiones'=>$_SESSION['usuarioJDPDWESLoginLogoff']->getNumAccesos(),
            ':fechaUltimaConexion'=>$_SESSION['usuarioJDPDWESLoginLogoff']->getFechaHoraUltimaConexion(),
            ':codUsuario'=>$_SESSION['usuarioJDPDWESLoginLogoff']->getCodUsuario()]
                );
    }
    
    public static function borrarUsuario(){
    }
    
    public static function validarCodNoExiste(){
        
    }
}

