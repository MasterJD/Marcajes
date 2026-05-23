<?php
    include 'conectar.php';
    $codigoe=$_REQUEST["codigoe"];	
    $nombre=$_REQUEST["nombre"];
    $codigod=$_REQUEST["codigod"];
    $codigoj=$_REQUEST["codigoj"];	
    $operador="UPDATE empleados SET nombre = '$nombre', codigod = '$codigod', codigoj = '$codigoj' WHERE codigoe = $codigoe";
    $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
?>
<script>
 window.location="VerEmpleados.php";
</script>
