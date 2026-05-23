<?php
  include 'conectar.php';
  $codigoe=$_REQUEST["codigoe"];	
  $nombre=$_REQUEST["nombre"];	
  $codigod=$_REQUEST["codigod"];	
  $codigoj=$_REQUEST["codigoj"];	
  $operador="INSERT INTO empleados (codigoe, nombre, codigod, codigoj) VALUES ('$codigoe', '$nombre','$codigod', '$codigoj') ON CONFLICT (codigoe) DO NOTHING";
  $result = pg_query($link, $operador);

  if(pg_affected_rows($result) > 0){
     echo '<script language="javascript">alert("Empleado registrado con exito!");</script>';
  }
  else{
    echo '<script language="javascript">alert("Ya existe un empleado con ese codigo");</script>';
  }
      
?>

<script>
  window.location="Empleados.html";
</script>
