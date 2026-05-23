<?php
  include 'conectar.php';  
  $codigod=$_GET["codigod"];
  $query = "DELETE FROM departamentos WHERE codigod=$codigod AND NOT EXISTS (SELECT FROM empleados WHERE departamentos.codigod = empleados.codigod)";
  $result = pg_query($link, $query) or die('Query failed: ' . pg_error());
  if(pg_affected_rows($result) > 0){
    echo '<script language="javascript">alert("Departamento eliminado con exito!");</script>';
 }
 else{
   echo '<script language="javascript">alert("No se puede eliminar este registro debido a que otros campos depenen de el");</script>';
 }
?>
<script>
 window.location="VerDepartamentos.php";
</script>

