<?php
    include 'conectar.php';
    $codigod=$_REQUEST["codigod"];
    $nombre=$_REQUEST["nombre"];
    $operador="INSERT INTO departamentos (codigod, nombre) VALUES ('$codigod', '$nombre') ON CONFLICT (codigod) DO NOTHING";
    $result = pg_query($link, $operador) or die('Query failed: ' . pg_error());

    if(pg_affected_rows($result) > 0){
        echo '<script language="javascript">alert("Departamento registrado con exito!");</script>';
    }
    else{
        echo '<script language="javascript">alert("Ya existe un departamento con ese codigo");</script>';
    }
?>
<script>
window.location="Departamentos.html";
</script>

