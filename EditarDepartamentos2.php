<?php
    include 'conectar.php';
    $codigod=$_REQUEST["codigod"];
    $nombre=$_REQUEST["nombre"];
    $operador="UPDATE departamentos SET nombre = '$nombre' WHERE codigod=$codigod";
    $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
?>
<script>
 window.location="VerDepartamentos.php";
</script>
