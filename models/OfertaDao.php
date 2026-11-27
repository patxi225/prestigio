
<?php
include_once __DIR__ . "/../config/dataBase.php";
class OfertaDAO
{
    public static function oferta100(){
        global $conexion;



        $sql = "SELECT * FROM ofertas
                WHERE activa = 1 AND tipo = 'descuento' AND fecha_inicio <= NOW()
        AND (fecha_fin IS NULL OR fecha_fin >= NOW())
                LIMIT 1";

        $consulta = $conexion->query($sql);



        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public static function oferta3x2(){
    global $conexion;

    $sql = "SELECT * FROM ofertas
            WHERE activa = 1
            AND tipo = 'combo'
            AND fecha_inicio <= NOW()
            AND (fecha_fin IS NULL OR fecha_fin >= NOW())
            LIMIT 1";

    $consulta = $conexion->query($sql);

    return $consulta->fetch(PDO::FETCH_OBJ);
}
}
