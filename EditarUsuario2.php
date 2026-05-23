<?php
 include 'conectar.php';
 $Id=$_REQUEST["Id"];	
 $Email=$_POST['Email'];
 $contraseña=$_POST['contraseña'];	
 $operador="UPDATE usuarios SET Email = '$Email', contraseña = '$contraseña' WHERE Id = $Id";
 $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());
      
?>
<script>
  window.location="VerUsuarios.php";
</script>
