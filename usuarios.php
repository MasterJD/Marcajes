<?php 
   include 'conectar.php';
   $email=$_POST['email'];
   $contraseña=$_POST['contraseña'];
   $operador="SELECT * FROM usuarios WHERE email='$email' AND contraseña='$contraseña' ";
   $result =pg_query($link,$operador) or die ("error");
   $continuar=false;
while( $row=pg_fetch_row($result) ) {
	$continuar=true;
}
?>
<script type="text/javascript">
continuar="<?php echo $continuar ?>";
if (continuar==true){
	document.location="index.html";
} else {
	document.location="menu.html";
}
</script>