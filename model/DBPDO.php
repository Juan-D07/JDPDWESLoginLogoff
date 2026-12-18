<?php
require_once 'model/DB.php';

class DBPDO implements DB {

    #[\Override]
    public static function ejecutarConsulta(string $sentenciaSQL, array $parametros): object {
        try {
            $miDB = new PDO(DSN, USER, PASS);

            $consultaSQL = $miDB->prepare($sentenciaSQL);

            $consultaSQL->execute($parametros);
            return $consultaSQL;
            
        } catch (PDOException $miExceptionPDO) {
            echo "<h3 style='margin-top:0;'>Error en la base de datos.</h3>";
            echo "<p><b>Mensaje:</b> " . $miExceptionPDO->getMessage() . "</p>";
            echo "<p><b>Código:</b> " . $miExceptionPDO->getCode() . "</p>";
            unset($miDB);
        }
    }
}
