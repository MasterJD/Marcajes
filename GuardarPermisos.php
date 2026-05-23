<?php
  include 'conectar.php';
  $codigop=$_REQUEST["codigop"];	
  $motivo=$_REQUEST["motivo"];	
  $fecha=$_REQUEST["fecha"];	
  $codigoe=$_REQUEST["codigoe"];	
  $operador="INSERT INTO permisos (codigop, motivo, fecha, codigoe) VALUES ('$codigop', '$motivo','$fecha', '$codigoe') ON CONFLICT (codigop) DO NOTHING";
  $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
  
  if(pg_affected_rows($result) > 0){
    echo '<script language="javascript">alert("Permiso registrado con exito!");</script>';
  }
  else{
    echo '<script language="javascript">alert("Ya existe un permiso con ese codigo");</script>';
  }
?>
<script>
  window.location="Permisos.html";
</script>
