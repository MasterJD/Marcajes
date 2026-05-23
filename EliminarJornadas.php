<?php
  include 'conectar.php';  
  $codigoj=$_REQUEST["codigoj"];
  $query = "DELETE FROM jornada WHERE codigoj=$codigoj AND NOT EXISTS (SELECT FROM empleados WHERE jornada.codigoj = empleados.codigoj)";
  $result = pg_query($link, $query) or die('Query failed: ' . pg_error());
  if(pg_affected_rows($result) > 0){
    echo '<script language="javascript">alert("Jornada eliminado con exito!");</script>';
 }
 else{
   echo '<script language="javascript">alert("No se puede eliminar este registro debido a que otros campos depenen de el");</script>';
 }
?>
<script>
 window.location="VerJornadas.php";
</script>
