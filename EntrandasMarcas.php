<?php 

    include 'conectar.php';
    $tipo_marca="Entrada";
    $hora="";
    $fecha="";
    $codigoe="";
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
	height: 25
    0px;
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
    <form action="GuardarMarca.php" method="post">
    Ingresar 
    <input type="text" readonly="readonly"name="tipo_marca" style="width:50px;height: 25px; " required value='<?php echo $tipo_marca ?>' >
         <br>
         <br>
         
        Codigo del Empleado
        <?php
                include 'conectar.php';
                $query = "SELECT codigoe , nombre FROM empleados";
                $result = pg_query($link, $query);

                echo "<select name='codigoe'>";
                while ($row = pg_fetch_array($result)) {
                    echo "<option value='" . $row['codigoe'] ."'>" . $row['codigoe'] ." " . $row['nombre'] ."</option>";
                }
                echo "</select>";
            ?>
        <br>
        <br>
        Fecha de Marca
        <br>
        <input type="date" readonly="readonly" name="fecha" style="border-radius: 25px; width:200px;height: 25px;" required   value='<?php echo date('Y-m-d');?>'>
        <br>
        <br>
        Hora de Entrada
        <br>
        <input type="time" readonly="readonly" name="hora" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo date("h:i") ?>' >
        <br>
        <br>
        
</select>
      <button class="loginbtn" type="submit" >Aceptar  </button> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <button class="cancelbtn" type="button" onclick="window.location='Marcas.html'"> Cancelar</button>
        </form> 
  
  </div>
</div>
</body>
