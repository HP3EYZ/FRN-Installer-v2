<?php

include_once "auth.php";

$id = $_GET["id"] ?? "";
$tipo = $_GET["tipo"] ?? "";

if($id=="" || $tipo==""){
    die("Datos incompletos");
}

$permitidos=[
"AdminList",
"AccessList",
"MuteList",
"BlockList"
];

if(!in_array($tipo,$permitidos)){
    die("Tipo ACL inválido");
}

$archivo="/opt/frnserver/acl/".$tipo.$id.".xml";

if(!file_exists($archivo)){
    die("Archivo ACL no existe");
}

$xml = simplexml_load_file($archivo);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title><?php echo htmlspecialchars($tipo); ?></title>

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

.card{
background:#1e2933;
padding:20px;
border-radius:10px;
margin-bottom:20px;
}

table{
width:100%;
background:#1e2933;
margin-top:20px;
border-collapse:collapse;
}

td,th{
padding:10px;
border-bottom:1px solid #333;
}

a{
color:#ffcc00;
}

.warning{
background:#8b0000;
padding:15px;
border-radius:8px;
margin-bottom:20px;
}

</style>

</head>

<body>

<div class="container">

<h1>
🔐 <?php echo htmlspecialchars($tipo); ?>
Sala <?php echo htmlspecialchars($id); ?>
</h1>

<div class="warning">

<b>Modo Solo Lectura</b><br><br>

La edición de ACL ha sido deshabilitada temporalmente para mantener la compatibilidad con el servidor Java FRN.

</div>

<div class="card">

<pre>

<?php

echo htmlspecialchars(file_get_contents($archivo));

?>

</pre>

</div>

<a href="acl_edit.php?id=<?php echo urlencode($id); ?>">
⬅ Volver
</a>

</div>

</body>

</html>
