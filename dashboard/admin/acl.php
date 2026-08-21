<?php

include_once "auth.php";
include_once "parser_server.php";

$aclPath="/opt/frnserver/acl";

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>ACL - FRN Panamá</title>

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
margin:15px;
border-radius:10px;
}

a{
display:inline-block;
padding:10px;
background:#2e7d32;
color:white;
text-decoration:none;
border-radius:5px;
}

</style>

</head>


<body>

<div class="container">

<h1>🔐 Administración ACL</h1>


<?php foreach($rooms as $room): ?>

<div class="card">

<h2>
Sala <?php echo $room["id"]; ?> -
<?php echo htmlspecialchars($room["nombre"]); ?>
</h2>


<a href="acl_edit.php?id=<?php echo $room["id"]; ?>">
Administrar ACL
</a>


</div>


<?php endforeach; ?>


</div>

</body>

</html>
