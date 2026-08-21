<?php

include_once "auth.php";

if(isset($_POST["guardar"])){

    $xmlFile="/opt/frnserver/acl/FRNPasswd.xml";

    $xml=simplexml_load_file($xmlFile);

    $user=$xml->addChild("User");
    $user->addChild("OperatorName",trim($_POST["nombre"]));
    $user->addChild("EMailAddress",trim($_POST["email"]));
    $user->addChild("Password",trim($_POST["password"]));
    $user->addChild("disabled","false");

    $tmp="/tmp/FRNPasswd.xml";

    $xml->asXML($tmp);

    exec("/usr/bin/sudo /usr/local/bin/frn-save-users.sh ".escapeshellarg($tmp));

    unlink($tmp);

    header("Location: usuarios.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Agregar Usuario</title>

<style>

body{
background:#101820;
color:white;
font-family:Arial;
}

form{
width:400px;
margin:40px auto;
background:#1e2933;
padding:20px;
border-radius:10px;
}

input{
width:100%;
padding:10px;
margin:10px 0;
box-sizing:border-box;
}

button{
padding:10px;
width:100%;
background:#1b5e20;
color:white;
border:none;
}

</style>

</head>

<body>

<form method="post">

<h2>Agregar Usuario</h2>

<input type="text" name="nombre" placeholder="Operador" required>

<input type="email" name="email" placeholder="Correo" required>

<input type="text" name="password" placeholder="Contraseña" required>

<button name="guardar">
Guardar
</button>

</form>

</body>

</html>
