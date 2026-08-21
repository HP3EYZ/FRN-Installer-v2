<?php

include_once "auth.php";
include_once "parser_server.php";

$xmlFile="/opt/frnserver/acl/FRNPasswd.xml";

$totalUsuarios=0;
$habilitados=0;
$deshabilitados=0;

if(file_exists($xmlFile)){

    $xml=simplexml_load_file($xmlFile);

    foreach($xml->User as $u){

        $totalUsuarios++;

        if((string)$u->disabled=="true"){
            $deshabilitados++;
        }else{
            $habilitados++;
        }

    }

}


$totalSalas=count($rooms);


$log="/opt/frnserver/logs/server_clients.log";

$clientes=0;

if(file_exists($log)){

    $lineas=file($log);

    foreach($lineas as $linea){

        if(strpos($linea,"connect")!==false ||
           strpos($linea,"CONNECT")!==false){

            $clientes++;

        }

    }

}


$pid=trim(shell_exec("pgrep -f FRN_Server.jar"));

$estado=($pid!="")?"ONLINE":"OFFLINE";

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Estadísticas FRN</title>

<style>

body{
background:#101820;
color:white;
font-family:Arial;
}

.container{
width:90%;
margin:30px auto;
}

.grid{

display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;

}

.card{

background:#1e2933;
padding:25px;
border-radius:10px;
text-align:center;

}

.numero{

font-size:32px;
color:#7CFC00;

}

.online{

color:#00ff00;
font-size:28px;

}

.offline{

color:red;
font-size:28px;

}

a{
color:#7CFC00;
}

</style>

</head>


<body>


<div class="container">


<h1>📊 Estadísticas FRN Panamá</h1>


<div class="grid">


<div class="card">
<h3>Usuarios</h3>
<div class="numero">
<?php echo $totalUsuarios; ?>
</div>
</div>


<div class="card">
<h3>Usuarios activos</h3>
<div class="numero">
<?php echo $habilitados; ?>
</div>
</div>


<div class="card">
<h3>Usuarios bloqueados</h3>
<div class="numero">
<?php echo $deshabilitados; ?>
</div>
</div>


<div class="card">
<h3>Salas</h3>
<div class="numero">
<?php echo $totalSalas; ?>
</div>
</div>


<div class="card">
<h3>Conexiones detectadas</h3>
<div class="numero">
<?php echo $clientes; ?>
</div>
</div>


<div class="card">

<h3>Servidor</h3>

<div class="<?php echo ($estado=="ONLINE")?"online":"offline"; ?>">

<?php echo $estado; ?>

</div>

</div>


</div>


<br>

<a href="index.php">⬅ Volver</a>


</div>


</body>

</html>
