<?php

include_once "auth.php";
include_once "parser_server.php";

$id=$_GET["id"] ?? "";

if($id==""){
    die("Sala no especificada");
}

$room=null;

foreach($rooms as $r){

    if($r["id"]==$id){
        $room=$r;
        break;
    }

}

if($room==null){
    die("Sala no encontrada");
}


$aclPath="/opt/frnserver/acl";


$files=[

"AdminList"=>"AdminList".$id.".xml",
"AccessList"=>"AccessList".$id.".xml",
"MuteList"=>"MuteList".$id.".xml",
"BlockList"=>"BlockList".$id.".xml"

];


?>


<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>ACL <?php echo $room["nombre"]; ?></title>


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
margin:15px 0;
border-radius:10px;
}

a{
background:#2e7d32;
color:white;
padding:10px;
text-decoration:none;
border-radius:5px;
}

</style>

</head>


<body>

<div class="container">


<h1>
🔐 ACL Sala: 
<?php echo htmlspecialchars($room["nombre"]); ?>
</h1>


<?php foreach($files as $nombre=>$archivo): ?>


<div class="card">

<h2>
<?php echo $nombre; ?>
</h2>


<p>
Archivo:
<?php echo $archivo; ?>
</p>


<a href="acl_list.php?tipo=<?php echo $nombre; ?>&id=<?php echo $id; ?>">
Administrar
</a>


</div>


<?php endforeach; ?>


<a href="acl.php">
⬅ Volver
</a>


</div>

</body>

</html>
