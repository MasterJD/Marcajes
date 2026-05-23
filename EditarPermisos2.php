<?php
 include 'conectar.php';
 $codigop=$_REQUEST["codigop"];	
 $motivo=$_REQUEST["motivo"];	
 $fecha=$_REQUEST["fecha"];	
 $codigoe=$_REQUEST["codigoe"];
 $operador="UPDATE permisos SET motivo = '$motivo', fecha = '$fecha', codigoe = '$codigoe' WHERE codigop = $codigop";
 $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
      
?>
<script>
  window.location="VerPermisos.php";
</script>
