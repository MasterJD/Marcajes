<?php 
    include 'conectar.php';
    $Id=$_REQUEST["Id"];
    $desplegar=' style="display:none" ';
    $operador="SELECT * FROM usuarios WHERE Id='$Id' ";
    $result=pg_query($link, $operador);
 
        while ($row=pg_fetch_row($result)){
             $Id=$row[0];
             $Email=$row[1];
             $contraseña=$row[2];
        }
?>
<html>
<head>
   <meta charset="utf-8"/> 
   <meta name="viewpoint" content="width=device-width">
   <link rel="stylesheet" type="text/css" href="bootstrap.js"/>
   <script src="jquery-3.2.1.min.js"></script>
   <script src="bootstrap.min.js"></script>
<style>
    .formulario {

	border-radius: 25px;
	width : 200px;
	height: 250px;
	position: absolute;
	left : 50%;
	top : 50%;
	transform : translate(-50%,-50%);
	-webkit-transform:translate(-50%,-50%);
	-moz-transform:translate(-50%,-50%);
	padding:25px;
	margin:20px;
	background-color:rgba(0,0,0,0.55);
	color:#CCC;
	-webkit-box-shadow: 20px 12px 5px 0px rgba(0,0,0,0.35);
	-moz-box-shadow:: 20px 10px 5px 0px rgba(0,0,0,0.35);
	box-shadow:: 20px 10px 5px 0px rgba(0,0,0,0.35);
}
   
    button{
	backround-color: #3CF;
	color: white;
	padding: 14px 20px;
	margin: 8px 0;
	border: none;
	cursor: pointer;
	width:100%;
}
    button:hover{
	opacity: 0.8;
	font-weight: bold;
}
.loginbtn{
	border-radius: 25px;
	width: auto;
	padding: 5px 10px;
	background-color: #093;
}
.cancelbtn{
	border-radius: 25px;
	width: auto;
	padding: 5px 10px;
	background-color: #F33;
}
  </style>
    </head>

<body background="fondo4.jpg">
<div class="container">
    <div class="formulario">
        Agregar Usuario
			<br>
			<br>
			<form action="EditarUsuario2.php" method="post">
        Numero Usuario
			<br>
			<input type="number"  readonly="readonly"  name="Id" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo $Id ?>' >
			<br>
			<br>
        Ingrese correo
			<br>
            <input type="email"  name="Email" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo $Email ?>' >
            <br>
			<br>
        Ingrese contraseña
			<br>
			<input type="password"  name="contraseña" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo $contraseña ?>' >
			
</select>
        <br>
        <br>
      <button class="loginbtn" type="submit" >Aceptar  </button> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <button class="cancelbtn" type="button" onclick="window.location='VerUsuarios.php'"> Cancelar</button>
        </form> 
  
  </div>
</div>
</body>