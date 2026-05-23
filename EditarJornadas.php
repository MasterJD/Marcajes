<?php 
    include 'conectar.php';
    $codigoj=$_REQUEST["codigoj"];
    $desplegar=' style="display:none" ';
    $operador="SELECT * FROM jornada WHERE codigoj='$codigoj' ";
    $result=pg_query($link, $operador);
 
        while ($row=pg_fetch_row($result)){
             $codigoj=$row[0];
             $nomjor=$row[3];
             $entrada=$row[1];
             $salida=$row[2];
    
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
	height: 350px;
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
         Agregar Jornadas
         <br>
         <br>
         <form action="EditarJornadas2.php" method="post">
        Numero de la Jornada
        <br>
        <input type="number" readonly="readonly" name="codigoj" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo $codigoj ?>' >
        <br>
        <br>
        Nombre de la Jornada
        <br>
        <input type="text"  name="nomjor" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo $nomjor ?>' >
        <br>
        <br>
        Hora de Entrada
        <br>
        <input type="time"  name="entrada" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo $entrada ?>' >
        <br>
        <br>
        Hora de Salida
        <br>
        <input type="time"  name="salida" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo $salida ?>' >
        <br>
        <br>
    
   
</select>
        <br>
        <br>
      <button class="loginbtn" type="submit" >Aceptar  </button> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <button class="cancelbtn" type="button" onclick="window.location='VerJornadas.php'"> Cancelar</button>
        </form> 
  
  </div>
</div>
</body>