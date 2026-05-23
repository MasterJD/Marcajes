<?php 
    include 'conectar.php';
    $codigoe=$_REQUEST["codigoe"];
    $desplegar=' style="display:none" ';
    $operador="SELECT * FROM empleados WHERE codigoe='$codigoe' ";
    $result=pg_query($link, $operador);
 
        while ($row=pg_fetch_row($result)){
             $codigoe=$row[0];
             $nombre=$row[1];
             $codigod=$row[2];
             $codigoj=$row[3];
    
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
height: 300px;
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
     Agregar Empleado
     <br>
     <br>
     <form action="EditarEmpleados2.php" method="post">
    Numero Empleado
    <br>
    <input type="number" readonly="readonly" name="codigoe" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo $codigoe ?>' >
    <br>
    <br>
    Nombre Empleado
    <br>
    <input type="text"  name="nombre" style="border-radius: 25px; width:200px;height: 25px;" required value='<?php echo $nombre ?>' >
    <br>
    <br>
    Departamento del Empleado
    <?php
            include 'conectar.php';
            $query = "SELECT codigod , nombre FROM departamentos";
            $result = pg_query($link, $query);

            echo "<select name='codigod'>";
            while ($row = pg_fetch_array($result)) {
                echo "<option value='" . $row['codigod'] ."'>" . $row['codigod'] ." " . $row['nombre'] ."</option>";
            }
            echo "</select>";
        ?>
    <br>
    <br>
    Jornada del Empleado<br>
    <?php
            include 'conectar.php';
            $query = "SELECT codigoj , nomjor FROM jornada";
            $result = pg_query($link, $query);

            echo "<select name='codigoj'>";
            while ($row = pg_fetch_array($result)) {
                echo "<option value='" . $row['codigoj'] ."'>" . $row['codigoj'] ." " . $row['nomjor'] ."</option>";
            }
            echo "</select>";
        ?>
    <br>
    <br>
</select>
  <button class="loginbtn" type="submit" >Aceptar  </button> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <button class="cancelbtn" type="button" onclick="window.location='VerEmpleados.php'"> Cancelar</button>
    </form> 

</div>
</div>
</body>
