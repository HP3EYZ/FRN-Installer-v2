<?php

include_once "auth.php";

$xmlFile="/opt/frnserver/acl/FRNPasswd.xml";

$xml=simplexml_load_file($xmlFile);

$id=isset($_GET["id"])?intval($_GET["id"]):0;

if(!isset($xml->User[$id])){

die("Usuario no encontrado.");

}

$user=$xml->User[$id];

if(isset($_POST["guardar"])){

$user->OperatorName=$_POST["nombre"];

$user->EMailAddress=$_POST["email"];

$user->Password=$_POST["password"];

$user->disabled=$_POST["disabled"];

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

<title>Editar Usuario</title>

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

input,select{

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

border:none;

cursor:pointer;

}

button:hover{

background:#2e7d32;

}

a{

color:#7CFC00;

text-decoration:none;

}

</style>

</head>

<body>

<form method="post">

<h2>Editar Usuario</h2>

<label>Operador</label>

<input
type="text"
name="nombre"
value="<?php echo htmlspecialchars($user->OperatorName); ?>"
required>

<label>Correo</label>

<input
type="email"
name="email"
value="<?php echo htmlspecialchars($user->EMailAddress); ?>"
required>

<label>Contraseña</label>

<input
type="text"
name="password"
value="<?php echo htmlspecialchars($user->Password); ?>"
required>

<label>Estado</label>

<select name="disabled">

<option value="false" <?php if((string)$user->disabled=="false") echo "selected"; ?>>

Habilitado

</option>

<option value="true" <?php if((string)$user->disabled=="true") echo "selected"; ?>>

Deshabilitado

</option>

</select>

<button name="guardar">

Guardar cambios

</button>

<br><br>

<a href="usuarios.php">

⬅ Volver

</a>

</form>

</body>

</html>
