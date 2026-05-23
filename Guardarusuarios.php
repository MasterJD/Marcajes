<?php
  include 'conectar.php';
  $Id=$_REQUEST["Id"];	
  $Email=$_POST['Email'];
  $contraseña=$_POST['contraseña'];	
  $operador="INSERT INTO usuarios (Id, Email, contraseña) VALUES ('$Id', '$Email','$contraseña') ON CONFLICT (Id) DO NOTHING";
  $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
  
  if(pg_affected_rows($result) > 0){
    echo '<script language="javascript">alert("Usuario registrado con exito!");</script>';
  }
  else{
    echo '<script language="javascript">alert("Ya existe un Usuario con ese codigo");</script>';
  }
?>
<script>
  window.location="VerUsuarios.php";
</script>

