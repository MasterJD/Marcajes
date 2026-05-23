<?php
  include 'conectar.php';
  $tipo_marca=$_REQUEST["tipo_marca"];	
  $hora=$_REQUEST["hora"];	
  $fecha=$_REQUEST["fecha"];	
  $codigoe=$_REQUEST["codigoe"];	
  $operador="INSERT INTO marcas (tipo_marca, hora, fecha, codigoe) VALUES ('$tipo_marca', '$hora','$fecha', '$codigoe') ON CONFLICT (tipo_marca, fecha, codigoe) DO NOTHING";
  $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
      
  if(pg_affected_rows($result) > 0){
     echo '<script language="javascript">alert("Marca registrada con exito!");</script>';
  }
  else{
    echo '<script language="javascript">alert("Marca ya registrada para este empleado");</script>';
  }
?>
<script>
  window.location="Marcas2.html";
</script>

 