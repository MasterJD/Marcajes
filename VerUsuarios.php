<html>
<head>
   <meta charset="utf-8"/> 
   <meta name="viewpoint" content="width=device-width">
   <link rel="stylesheet" type="text/css" href="bootstrap.js"/>
   <script src="jquery-3.2.1.min.js"></script>
   <script src="bootstrap.min.js"></script>
<style>
.container {
	position: center;
	left : 50%;
    top : 8%;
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
	background-color: royalblue;
}
.button1 {
    position:absolute;
    top:0;
    right:0;
    display: inline-block;
    text-align: center;
    vertical-align: middle;
    padding: 4px 6px;
    border: 1px solid #a12727;
    border-radius: 8px;
    background: #ff4a4a;
    background: -webkit-gradient(linear, left top, left bottom, from(#ff4a4a), to(#fc0303));
    background: -moz-linear-gradient(top, #ff4a4a, #fc0303);
    background: linear-gradient(to bottom, #ff4a4a, #fc0303);
    font: normal normal bold 20px arial;
    color: #ffffff;
    text-decoration: none;
}
.button1:hover,
.button1:focus {
    background: #ff5959;
    background: -webkit-gradient(linear, left top, left bottom, from(#ff5959), to(#ff0404));
    background: -moz-linear-gradient(top, #ff5959, #ff0404);
    background: linear-gradient(to bottom, #ff5959, #ff0404);
    color: #ffffff;
    text-decoration: none;
}
.button1:active {
    background: #982727;
    background: -webkit-gradient(linear, left top, left bottom, from(#982727), to(#fc0303));
    background: -moz-linear-gradient(top, #982727, #fc0303);
    background: linear-gradient(to bottom, #982727, #fc0303);
}
.button3 {
    position:absolute;
    top:40px;
    right:0;
    display: inline-block;
    text-align: center;
    vertical-align: middle;
    padding: 4px 18px;
    border: 1px solid #12a621;
    border-radius: 8px;
    background: #1dff35;
    background: -webkit-gradient(linear, left top, left bottom, from(#1dff35), to(#12a621));
    background: -moz-linear-gradient(top, #1dff35, #12a621);
    background: linear-gradient(to bottom, #1dff35, #12a621);
    text-shadow: #001402 1px 0px 0px;
    font: normal normal bold 20px arial;
    color: #ffffff;
    text-decoration: none;
}
.button3:hover,
.button3:focus {
    border: 1px solid ##16d029;
    background: #23ff40;
    background: -webkit-gradient(linear, left top, left bottom, from(#23ff40), to(#16c728));
    background: -moz-linear-gradient(top, #23ff40, #16c728);
    background: linear-gradient(to bottom, #23ff40, #16c728);
    color: #ffffff;
    text-decoration: none;
}
.button3:active {
    background: #12a621;
    background: -webkit-gradient(linear, left top, left bottom, from(#12a621), to(#12a621));
    background: -moz-linear-gradient(top, #12a621, #12a621);
    background: linear-gradient(to bottom, #12a621, #12a621);
}


    </style>
    </head>

<body background="fondo4.jpg">
<a class="button3" href="IngresarUsuario.php">Nuevo</a>
<a class="button1" href="index.html">Regresar</a>
<div class="container">
<center>
 <table border = '1' class="table">
    <?php
    include 'conectar.php';
    $result=pg_query($link, "SELECT * FROM usuarios ");
    echo "<tr>";
    echo "<th>Correos asociados</th>";
    echo"<th>Editar</th>";
    echo"<th>Eliminar</th>";
    echo"</tr>";
    while ($row=pg_fetch_row($result)){
        echo "<td>".$row[1]."</td>";
        echo "<td onClick='editar(".'"'.$row[0].'"'.")'><img src ='editar.png'></td>";
        echo "<td onClick='update(".'"'.$row[0].'"'.")'><img src ='eliminar.png'></td>";
       echo "</tr>";
    }
  ?>
     
<script>
   function editar(_Id){
       pagina='EditarUsuario.php?Id='+_Id;
       window.location=pagina;
   }
    function update(_Id){
       pagina='EliminarUsuario.php?Id='+_Id;
       window.location=pagina;
   }
</script>
 </table>
</center>
</div>
</body>
</html>