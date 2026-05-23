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
	height: 280px;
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


</div>

<body  background="fondologin2.jpg">

<div class="formulario">
<div class = "logeo">
  <center>
 <br>

</center>

 	<form action="usuarios.php" method="post">
	 <label> <span style="color: #FFF">Ingrese Usuario</span></label>
	 </p>
  <label> <span style="color: #FFF">Email</span></label>
</p>
<p>
  <input type="email" placeholder="  Ingresar email" name="email"  required style="border-radius: 25px;
  width:200px;
	height: 25px;">
  </p>
<p style="color: #66F"><br>
  <label> <span style="color: #FFF">Contraseña</span></label>
</p>
<p>

  <input type="password" placeholder="  Ingresar contraseña" name="contraseña" required
  style="border-radius: 25px;
  width:200px;
	height: 25px;">
     <br>
</p>
<button class="loginbtn" type="submit" >Login  </button>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<button class="cancelbtn" type="button" onclick="window.location='menu.html'"> Cancelar</button>
</form>
</body>

</html>