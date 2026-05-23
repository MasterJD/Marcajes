<?php
 include 'conectar.php';
 $codigop=$_REQUEST["codigop"];	
 $operador="DELETE FROM permisos WHERE codigop=$codigop";
 $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
      
?>
<script>
  window.location="VerPermisos.php";
</script>
