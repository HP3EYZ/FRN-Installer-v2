<?php

include_once "auth.php";
include_once "parser_server.php";
include_once "lib_serverproperties.php";

$propertyFile="/opt/frnserver/server.properties";

$roomID=isset($_GET["id"]) ? $_GET["id"] : "";

if($roomID==""){
    die("Sala no especificada.");
}

$room=null;

foreach($rooms as $r){

    if($r["id"]==$roomID){

        $room=$r;
        break;

    }

}

if($room==null){
    die("Sala no encontrada.");
}

if(isset($_POST["guardar"])){

    $lineas=file($propertyFile,FILE_IGNORE_NEW_LINES);

    actualizarPropiedad(
        $lineas,
        "net".$roomID,
        trim($_POST["nombre"])
    );

    actualizarPropiedad(
        $lineas,
        "net".$roomID."_enable",
        trim($_POST["enable"])
    );

    actualizarPropiedad(
        $lineas,
        "net".$roomID."_owner",
        trim($_POST["owner"])
    );

    actualizarPropiedad(
        $lineas,
        "net".$roomID."_tot",
        trim($_POST["tot"])
    );

    actualizarPropiedad(
        $lineas,
        "net".$roomID."_speechpause_msg",
        trim($_POST["mensaje"])
    );

    guardarServerProperties(
        $propertyFile,
        $lineas
    );

    header("Location: salas.php");
    exit;

}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Editar Sala</title>

<style>

body{
    margin:0;
    background:#101820;
    color:white;
    font-family:Arial,Helvetica,sans-serif;
}

form{
    width:500px;
    margin:40px auto;
    background:#1e2933;
    padding:20px;
    border-radius:10px;
}

input,
select,
textarea{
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

<h2>Editar Sala <?php echo htmlspecialchars($roomID); ?></h2>

<label>Nombre</label>

<input
type="text"
name="nombre"
value="<?php echo htmlspecialchars($room["nombre"]); ?>"
required>

<label>Estado</label>

<select name="enable">

<option value="yes" <?php if($room["enable"]=="yes") echo "selected"; ?>>
Activa
</option>

<option value="no" <?php if($room["enable"]=="no") echo "selected"; ?>>
Deshabilitada
</option>

</select>

<label>Propietario</label>

<input
type="text"
name="owner"
value="<?php echo htmlspecialchars($room["owner"]); ?>">

<label>TOT</label>

<input
type="number"
name="tot"
value="<?php echo htmlspecialchars($room["tot"]); ?>">

<label>Mensaje de bienvenida</label>

<textarea
name="mensaje"
rows="4"><?php echo htmlspecialchars($room["speech"]); ?></textarea>

<button
type="submit"
name="guardar">

💾 Guardar cambios

</button>

<br><br>

<a href="salas.php">⬅ Volver a Salas</a>

</form>

</body>
</html>

