<?php

include_once "auth.php";

$xmlFile="/opt/frnserver/acl/FRNPasswd.xml";

if(!file_exists($xmlFile)){
    die("No se encontró FRNPasswd.xml");
}

$xml=simplexml_load_file($xmlFile);

if($xml===false){
    die("Error al leer FRNPasswd.xml");
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Usuarios - <?php echo DASHBOARD_TITLE; ?></title>

<style>

body{
margin:0;
background:#101820;
color:#fff;
font-family:Arial,Helvetica,sans-serif;
}

.header{
background:#1b5e20;
padding:20px;
text-align:center;
}

.container{
width:95%;
max-width:1200px;
margin:auto;
padding:20px;
}

.card{
background:#1e2933;
padding:20px;
border-radius:10px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:10px;
border-bottom:1px solid #444;
text-align:left;
}

a{
color:#7CFC00;
text-decoration:none;
}

</style>

</head>

<body>

<div class="header">

<h1>Administración de Usuarios</h1>

</div>

<div class="container">

<div class="card">

<h2>Usuarios registrados</h2>

<p>

<a href="add_user.php">

➕ Agregar usuario

</a>

</p>

<table>

<tr>

<th>Operador</th>

<th>Email</th>

<th>Estado</th>
<th>Acciones</th>

</tr>

<?php
$i=0;
foreach($xml->User as $u){

echo "<tr>";

echo "<td>".$u->OperatorName."</td>";

echo "<td>".$u->EMailAddress."</td>";

if((string)$u->disabled=="false"){

    echo "<td>🟢 Habilitado</td>";

}else{

    echo "<td>🔴 Deshabilitado</td>";

}

echo "<td>";

echo "<a href='edit_user.php?id=".$i."'>✏ Editar</a> | ";


if((string)$u->disabled=="false"){

echo "<a href='disable_user.php?id=".$i."'>🚫 Bloquear</a> | ";

}else{

echo "<a href='disable_user.php?id=".$i."'>✅ Habilitar</a> | ";

}

echo "<a href='delete_user.php?id=".$i."' onclick=\"return confirm('¿Eliminar usuario?');\">🗑 Eliminar</a>";

echo "</td>";

echo "</tr>";

$i++;
}

?>

</table>

<br>

<a href="index.php">← Volver al Panel de Administracion</a>

</div>

</div>

</body>

</html>
