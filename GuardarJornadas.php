<?php
    include 'conectar.php';
    $codigoj=$_REQUEST["codigoj"];
    $nomjor=$_REQUEST["nomjor"];
    $entrada=$_REQUEST["entrada"];
    $salida=$_REQUEST["salida"];
    $operador="INSERT INTO jornada (codigoj, nomjor, entrada, salida) VALUES ('$codigoj', '$nomjor','$entrada', '$salida') ON CONFLICT (codigoj) DO NOTHING";
    $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
  
    if(pg_affected_rows($result) > 0){
        echo '<script language="javascript">alert("Jornada registrada con exito!");</script>';
    }
    else{
        echo '<script language="javascript">alert("Ya existe una jornada con ese codigo");</script>';
    }
?>
<script>
window.location="jornadas.html";
</script>