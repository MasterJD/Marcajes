<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewpoint" content="width=device-width">
    <link rel="stylesheet" type="text/css" href="bootstrap.js"/>
    <script src="jquery-3.2.1.min.js"></script>
    <script src="bootstrap.min.js"></script>
    <link href="estilos/style.css" rel="stylesheet" type="text/css">
     <title>
        Reportes
     </title>
     <style>
      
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
        div {
            text-align: left;
            background-color: lightgrey;
            width: 1000px;
            border: 5px solid black;
            padding: 50px;
            margin: 20px;
        }
        div2 {
            text-align: center;
        }

     </style>
  </head>
  <body background="fondo4.jpg">
    <center>
        <div>
            <table border = '1' class="table" style="text-align:center;">

            <div2>
                <H3>Reportes de Entradas y Salidas del 
                <?php
                    $fechaE=$_REQUEST["fechaE"];
                    $fechaS=$_REQUEST["fechaS"];
                    echo $fechaE;
                    echo " a ";          
                    echo $fechaS;
                    ?>
                </H3>
            </div2>

            <H5>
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
                echo "Empleado: ";
                echo $codigoe;
                echo " - ";
                echo $nombre;
                echo "<br>";

                $operador2="SELECT * FROM departamentos WHERE codigod='$codigod' ";
                $result2=pg_query($link, $operador2);
 
                while ($row=pg_fetch_row($result2)){
                    $codigod=$row[0];
                    $nombred=$row[1];
                }
                echo "Departamento:  ";
                echo $codigod;
                echo " - ";
                echo $nombred;
                echo "<br>";
                echo "<br>";

                $operador3="SELECT * FROM jornada WHERE codigoj='$codigoj' ";
                $result3=pg_query($link, $operador3);
            
                while ($row=pg_fetch_row($result3)){
                    $codigoj=$row[0];
                    $nomjor=$row[3];
                    $entrada=$row[1];
                    $salida=$row[2];
                }
                echo "Jornada:  ";
                echo $nomjor;
                echo " de ";
                echo $entrada;
                echo " a ";
                echo $salida;
                echo "<br>";

                echo "<tr>";
                echo "<th>Fecha</th>";
                echo "<th>Entrada</th>";
                echo "<th>Salida</th>";
                echo "<th>Entrada Tarde minutos</th>";
                echo "<th>Salida Temprano minutos</th>";
                echo "<th>Horas Trabajadas</th>";
                echo "<th>Observaciones/Permisos</th>";
                echo"</tr>";
                $salida2 = 0;
                $entrada2 = 0;
                $salidat = 0;
                $entradat = 0;
                $horast = 0;
                $horast = "";
                $totale=0;
                $totals=0;
                $horas2= "";
                $horas3= "";
                $horas4= "";
                $horas5= "";

                $operador5="SELECT  * FROM marcas WHERE codigoe='$codigoe' AND fecha BETWEEN '$fechaE' AND '$fechaS'";
                $result5=pg_query($link, $operador5);
                $operador4="SELECT  * FROM permisos WHERE codigoe='$codigoe'";
                $result4=pg_query($link, $operador4);
                while ($row=pg_fetch_row($result4)){
                    $codigopx=$row[0];
                    $motivox=$row[1];
                    $fechax=$row[2];
                    $codigoex=$row[3];
                while ($row2=pg_fetch_row($result5)){
                    $tipo_marca=$row2[0];
                    $hora=$row2[1];
                    $fecha=$row2[2];
                    $codigoe=$row2[2];
                    if ($tipo_marca == "Entrada                                           "){
                      $entrada2 = date("H:i",strtotime( $row2[1]) );
                      $horas2=date("H:i",strtotime($entrada2) );
                      $horas3=date("H:i",strtotime($entrada) );
                    if ($horas2 < $horas3){
                        $entradat = $horas3=date("i",strtotime("00:00"));
                        $totale= $totale + $entradat;
                    }else {
                      $entradat=date("i",strtotime($entrada2) - strtotime($entrada) );
                      $totale= $totale + $entradat;
                    }
                      if ($fechax == $fecha){
                        $salida2="*";
                        $horast ="*";
                        $motivo = $motivox;
                        $salidat=date("i",strtotime("00:00"));
                        echo "<tr>";
                      echo "<td>".$fecha."</td>";
                      echo "<td>".$entrada2."</td>";
                      echo "<td>".$salida2."</td>";
                      echo "<td>".$entradat."</td>";
                      echo "<td>".$salidat."</td>";
                      echo "<td>".$horast."</td>";
                      echo "<td>".$motivo."</td>";
                      echo "</tr>";
                      }else {
                        $motivo ="";
                      }
                    }
                   else{
                    $salida2 = date("H:i",strtotime( $row2[1]) );
                    $horas4=date("H:i",strtotime($salida2) );
                    $horas5=date("H:i",strtotime($salida) );
                    if ($horas4 > $horas5){
                        $salidat = $horas5=date("i",strtotime("00:00"));
                        $totals= $totals + $salidat;
                    }else {
                      $salidat=date("i",strtotime($salida) - strtotime($salida2) );
                      $totals= $totals + $salidat;
                    }
                    $horast=date("H:i",strtotime($salida2) - strtotime($entrada2) );

                    if ($fechax == $fecha){
                        $entrada2 ="*";
                        $horast ="*";
                        $entradat =date("i",strtotime("00:00"));
                        $motivo = $motivox;
                      }else {
                        $motivo ="";
                      }
                      echo "<tr>";
                      echo "<td>".$fecha."</td>";
                      echo "<td>".$entrada2."</td>";
                      echo "<td>".$salida2."</td>";
                      echo "<td>".$entradat."</td>";
                      echo "<td>".$salidat."</td>";
                      echo "<td>".$horast."</td>";
                      echo "<td>".$motivo."</td>";
                      echo "</tr>";
                   }
                   
                }  
                }
                $operador6= "SELECT * FROM  permisos as t1 LEFT JOIN marcas as t2 ON t1.fecha=t2.fecha WHERE t2.fecha IS NULL";
                $result6=pg_query($link, $operador6);
                while ($row=pg_fetch_row($result6)){
                    $codigop=$row[0];
                    $motivo=$row[1];
                    $fechas=$row[2];
                    $codigoes=$row[3];
                    if ($codigoes == $codigoe){
                    $salida2="*";
                    $horast ="*";
                    $entrada2 ="*";
                    $entradat=date("i",strtotime("00:00"));
                    $salidat=date("i",strtotime("00:00"));
                    $horast=date("i",strtotime("00:00"));
                    echo "<tr>";
                  echo "<td>".$fechas."</td>";
                  echo "<td>".$entrada2."</td>";
                  echo "<td>".$salida2."</td>";
                  echo "<td>".$entradat."</td>";
                  echo "<td>".$salidat."</td>";
                  echo "<td>".$horast."</td>";
                  echo "<td>".$motivo."</td>";
                  echo "</tr>";
                  }else{

                  }
                }
                $blanco="";
                $total="Total";
                echo "<tr>";
                echo "<td>".$blanco."</td>";
                echo "<td>".$blanco."</td>";
                echo "<td>".$total."</td>";
                echo "<td>".$totale."</td>";
                echo "<td>".$totals."</td>";
                echo "<td>".$blanco."</td>";
                echo "<td>".$blanco."</td>";
                echo "</tr>";
            ?>
            </table>
        </div>
    </center>

    <center>
        <a class="button1" href="Reportes.php">Regresar</a>
    </center>
  </body>
</html>