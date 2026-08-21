
<?php

include_once "auth.php";

$propertyFile="/opt/frnserver/server.properties";


function siguienteNet($archivo){

    $max=0;

    $lines=file($archivo);

    foreach($lines as $line){

        if(preg_match('/net([0-9]+)=/', $line, $m)){

            $num=intval($m[1]);

            if($num>$max){
                $max=$num;
            }

        }

    }

    return str_pad($max+1,2,"0",STR_PAD_LEFT);

}


if(isset($_POST["guardar"])){

    $id=siguienteNet($propertyFile);


    $backup=$propertyFile.".backup";

    copy($propertyFile,$backup);


    $nuevo=[];

    $nuevo[]="";
    $nuevo[]="# Nueva sala creada desde Panel Administración";
    $nuevo[]="net".$id."=".$_POST["nombre"];
    $nuevo[]="net".$id."_enable=".$_POST["enable"];
    $nuevo[]="net".$id."_owner=".$_POST["owner"];
    $nuevo[]="net".$id."_tot=".$_POST["tot"];
    $nuevo[]="net".$id."_speechpause_msg=".$_POST["mensaje"];
    $nuevo[]="";


    $temp="/tmp/server.properties.new";


$actual=file_get_contents("/opt/frnserver/server.properties");


$nuevoContenido=$actual . PHP_EOL . implode(PHP_EOL,$nuevo) . PHP_EOL;


file_put_contents(
    $temp,
    $nuevoContenido
);


exec("cat ".$temp." | sudo /usr/local/bin/frn-edit-properties.sh");


    header("Location: salas.php");

    exit;

}

?>


<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>Nueva Sala FRN</title>


<style>

body{

background:#101820;
color:white;
font-family:Arial;

}


form{

width:450px;
margin:40px auto;
background:#1e2933;
padding:20px;
border-radius:10px;

}


input,select,textarea{

width:100%;
padding:10px;
margin:10px 0;
box-sizing:border-box;

}


button{

width:100%;
padding:12px;
background:#1b5e20;
color:white;
border:0;

}


a{

color:#7CFC00;

}

</style>


</head>


<body>


<form method="post">


<h2>➕ Nueva Sala FRN</h2>


<label>Nombre de Sala</label>

<input 
type="text"
name="nombre"
placeholder="Ejemplo: Panama Norte"
required>


<label>Estado</label>

<select name="enable">

<option value="yes">
Activa
</option>

<option value="no">
Deshabilitada
</option>

</select>


<label>Propietario</label>

<input
type="text"
name="owner"
value="hp3eyz@gmx.com">


<label>TOT</label>

<input
type="text"
name="tot"
value="180">


<label>Mensaje bienvenida</label>

<textarea
name="mensaje">Welcome {callsign} !</textarea>


<button name="guardar">

💾 Crear Sala

</button>


<br><br>

<a href="salas.php">

⬅ Volver

</a>


</form>


</body>

</html>
