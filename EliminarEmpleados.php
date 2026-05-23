<?php
  include 'conectar.php';
  $codigoe=$_REQUEST["codigoe"];
  $query1 = "DELETE FROM marcas WHERE codigoe=$codigoe";
  $query = "DELETE FROM empleados WHERE codigoe=$codigoe AND NOT EXISTS (SELECT FROM permisos WHERE empleados.codigoe = permisos.codigoe)";
  $result1 = pg_query($link, $query1) or die('Query failed: ' . pg_error());
  $result = pg_query($link, $query) or die('Query failed: ' . pg_error());
  if(pg_affected_rows($result) > 0){
    echo '<script language="javascript">alert("Empleado eliminado con exito!");</script>';
 }
 else{
   echo '<script language="javascript">alert("No se puede eliminar este registro debido a que otros campos depenen de el");</script>';
 }
?>
<script>
 window.location="VerEmpleados.php";
</script>
