<?php
 include 'conectar.php';
 $Id=$_REQUEST["Id"];	
 $operador="DELETE FROM usuarios WHERE Id=$Id";
 $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
      
?>
<script>
  window.location="VerUsuarios.php";
</script>

