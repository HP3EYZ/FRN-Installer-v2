<?php

session_start();

include_once "auth.php";

/* Procesar acciones */

if(isset($_GET["accion"])){

    $accion=$_GET["accion"];

    if(in_array($accion,["start","stop","restart"])){

        exec("/usr/bin/sudo /usr/local/bin/frn-control.sh ".$accion);

        header("Location: server.php");
        exit;
    }
}

/* Estado del servicio */

$service=trim(shell_exec("systemctl is-active frnserver.service"));

$estado=($service=="active")?"ONLINE":"OFFLINE";

/* PID */

$pid=trim(shell_exec("pgrep -f FRN_Server.jar"));

/* Memoria */

if($pid!=""){

    $mem=trim(shell_exec("ps -o rss= -p $pid"));

    $mem=round($mem/1024,2)." MB";

    $inicio=trim(shell_exec("ps -p $pid -o lstart="));

}else{

    $mem="-";

    $inicio="-";

}

/* Información del VPS */

$hostname=trim(shell_exec("hostname"));

$kernel=trim(shell_exec("uname -r"));

$uptime=trim(shell_exec("uptime -p"));

$cpu=trim(shell_exec("cut -d ' ' -f1-3 /proc/loadavg"));

$ram=trim(shell_exec("free -h | awk '/Mem:/ {print $3\" / \"$2}'"));

$disk=trim(shell_exec("df -h / | awk 'NR==2 {print $3\" / \"$2\" (\"$5\")\"}'"));

?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Servidor FRN</title>

<style>

body{
margin:0;
background:#101820;
font-family:Arial,Helvetica,sans-serif;
color:#fff;
}

.header{
background:#1b5e20;
padding:20px;
text-align:center;
}

.container{
width:95%;
max-width:1100px;
margin:auto;
padding:20px;
}

.card{
background:#1e2933;
padding:20px;
margin-bottom:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.4);
}

table{
width:100%;
border-collapse:collapse;
}

td{
padding:10px;
border-bottom:1px solid #444;
}

.ok{
color:#00ff66;
font-size:24px;
font-weight:bold;
}

.off{
color:#ff4040;
font-size:24px;
font-weight:bold;
}

.buttons{
display:flex;
gap:15px;
flex-wrap:wrap;
margin-top:20px;
}

.btn{
display:inline-block;
padding:12px 20px;
background:#2e7d32;
color:#fff;
text-decoration:none;
border-radius:6px;
font-weight:bold;
}

.btn:hover{
background:#43a047;
}

.back{
display:inline-block;
margin-top:20px;
color:#7CFC00;
text-decoration:none;
font-weight:bold;
}

</style>

</head>

<body>

<div class="header">

<h1>Servidor FRN Panamá</h1>

</div>

<div class="container">

<div class="card">

<h2 class="<?php echo ($estado=="ONLINE")?"ok":"off"; ?>">

<?php echo ($estado=="ONLINE")?"🟢 ONLINE":"🔴 OFFLINE"; ?>

</h2>

<table>

<tr>
<td><b>Servicio</b></td>
<td><?php echo $service; ?></td>
</tr>

<tr>
<td><b>PID</b></td>
<td><?php echo ($pid!="")?$pid:"-"; ?></td>
</tr>

<tr>
<td><b>Memoria Java</b></td>
<td><?php echo $mem; ?></td>
</tr>

<tr>
<td><b>Iniciado</b></td>
<td><?php echo $inicio; ?></td>
</tr>

<tr>
<td><b>Ruta</b></td>
<td>/opt/frnserver</td>
</tr>

</table>

</div>

<div class="card">

<h2>Información del VPS</h2>

<table>

<tr>
<td><b>Hostname</b></td>
<td><?php echo $hostname; ?></td>
</tr>

<tr>
<td><b>Kernel</b></td>
<td><?php echo $kernel; ?></td>
</tr>

<tr>
<td><b>Uptime</b></td>
<td><?php echo $uptime; ?></td>
</tr>

<tr>
<td><b>Carga CPU</b></td>
<td><?php echo $cpu; ?></td>
</tr>

<tr>
<td><b>RAM</b></td>
<td><?php echo $ram; ?></td>
</tr>

<tr>
<td><b>Disco</b></td>
<td><?php echo $disk; ?></td>
</tr>

</table>

</div>

<div class="card">

<h2>Control del Servidor</h2>

<div class="buttons">

<a class="btn" href="server.php?accion=start">
▶ Iniciar
</a>

<a class="btn" href="server.php?accion=stop">
■ Detener
</a>

<a class="btn" href="server.php?accion=restart">
↻ Reiniciar
</a>

</div>

</div>

<a class="back" href="index.php">⬅ Volver al Panel</a>

</div>

</body>

</html>
