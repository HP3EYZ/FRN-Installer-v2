<?php

include_once "auth.php";
include_once "parser_server.php";

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Administración de Salas</title>

<style>

body{
margin:0;
background:#101820;
color:#ffffff;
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
box-shadow:0 0 10px rgba(0,0,0,.5);
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#263238;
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

a:hover{
text-decoration:underline;
}

.enabled{
color:#00ff66;
font-weight:bold;
}

.disabled{
color:#ff4040;
font-weight:bold;
}

</style>

</head>

<body>

<div class="header">

<h1>Administración de Salas FRN</h1>

</div>

<div class="container">

<div class="card">

<h2>Salas configuradas</h2>

<p>

<a href="add_room.php">

➕ Nueva Sala

</a>

</p>

<table>

<tr>

<th>ID</th>

<th>Nombre</th>

<th>Estado</th>

<th>Propietario</th>

<th>TOT</th>

<th>Acciones</th>

</tr>

<?php

if(count($rooms)==0){

echo "<tr>";

echo "<td colspan='6'>No existen salas configuradas.</td>";

echo "</tr>";

}else{

foreach($rooms as $r){

echo "<tr>";

echo "<td>".$r["id"]."</td>";

echo "<td>".$r["nombre"]."</td>";

if($r["enable"]=="yes"){

echo "<td class='enabled'>🟢 Activa</td>";

}else{

echo "<td class='disabled'>🔴 Deshabilitada</td>";

}

echo "<td>".$r["owner"]."</td>";

echo "<td>".$r["tot"]."</td>";

echo "<td>";

echo "<a href='edit_room.php?id=".$r["id"]."'>✏ Editar</a>";

echo " | ";

echo "<a href='delete_room.php?id=".$r["id"]."' onclick=\"return confirm('¿Eliminar esta sala?');\">🗑 Eliminar</a>";

echo "</td>";

echo "</tr>";

}

}

?>

</table>

<br>

<a href="index.php">

⬅ Volver al Panel de Administración

</a>

</div>

</div>

</body>

</html>
