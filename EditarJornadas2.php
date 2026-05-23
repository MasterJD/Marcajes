<?php
    include 'conectar.php';
    $codigoj=$_REQUEST["codigoj"];
    $nomjor=$_REQUEST["nomjor"];
    $entrada=$_REQUEST["entrada"];
    $salida=$_REQUEST["salida"];
    $operador="UPDATE jornada SET nomjor = '$nomjor', entrada = '$entrada', salida = '$salida' WHERE codigoj = $codigoj";
    $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
?>
<script>
 window.location="VerJornadas.php";
</script>
