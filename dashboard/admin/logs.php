<?php

include_once "auth.php";

$dir="/opt/frnserver/logs";

/* Obtener listas */

$serverLogs=glob($dir."/server.log*");
$clientLogs=glob($dir."/server_clients.log*");

rsort($serverLogs);
rsort($clientLogs);

/* Selección */

$tipo=$_GET["tipo"] ?? "server";
$file=$_GET["file"] ?? "";

$lista=($tipo=="clients") ? $clientLogs : $serverLogs;

if($file==""){

    $ruta=$lista[0] ?? "";

}else{

    $ruta=$dir."/".basename($file);

}

$titulo=($tipo=="clients") ? "Log de Clientes" : "Log del Servidor";

/* Leer archivo */

if(file_exists($ruta)){

    $lineas=file($ruta);

    $contenido=implode("",array_slice($lineas,-300));

}else{

    $contenido="Archivo no encontrado.";

}

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta http-equiv="refresh" content="10">

<title>Logs FRN</title>

<style>

body{
background:#101820;
color:white;
font-family:Arial;
margin:0;
}

.container{
width:95%;
margin:auto;
padding:20px;
}

.card{
background:#1e2933;
padding:20px;
border-radius:10px;
margin-bottom:20px;
}

.grid{
display:grid;
grid-template-columns:280px 280px;
gap:20px;
margin-bottom:20px;
}

select{

width:100%;
padding:8px;
font-size:15px;

}

pre{

background:#000;
color:#00ff66;
padding:15px;
height:650px;
overflow:auto;
white-space:pre-wrap;

}

a{

color:#7CFC00;
text-decoration:none;

}

h1{

margin-top:0;

}

</style>

</head>

<body>

<div class="container">

<h1>📄 <?php echo $titulo; ?></h1>

<div class="grid">

<div class="card">

<h3>Servidor</h3>

<form method="get">

<input type="hidden" name="tipo" value="server">

<select name="file" onchange="this.form.submit()">

<?php

foreach($serverLogs as $f){

$n=basename($f);

$s=($ruta==$f)?"selected":"";

echo "<option $s>$n</option>";

}

?>

</select>

</form>

</div>

<div class="card">

<h3>Clientes</h3>

<form method="get">

<input type="hidden" name="tipo" value="clients">

<select name="file" onchange="this.form.submit()">

<?php

foreach($clientLogs as $f){

$n=basename($f);

$s=($ruta==$f)?"selected":"";

echo "<option $s>$n</option>";

}

?>

</select>

</form>

</div>

</div>

<div class="card">

<pre><?php echo htmlspecialchars($contenido); ?></pre>

</div>

<p>

<a href="index.php">⬅ Volver al Panel</a>

</p>

</div>

</body>

</html>
