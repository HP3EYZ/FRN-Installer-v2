<?php

include_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        file_exists(PANEL_USERS_FILE) &&
        $usuario !== "" &&
        $password !== ""
    ) {

        $xml = simplexml_load_file(PANEL_USERS_FILE);

        if ($xml !== false) {

            foreach ($xml->User as $user) {

                $storedUser = (string)$user->Username;
                $storedPass = (string)$user->Password;
                $disabled   = (string)$user->disabled;

                if (
                    $disabled !== "true" &&
                    hash_equals($storedUser, $usuario) &&
                    hash_equals($storedPass, $password)
                ) {

                    session_regenerate_id(true);

                    $_SESSION["logged"] = true;
                    $_SESSION["admin_user"] = $usuario;

                    header("Location: index.php");
                    exit;
                }
            }
        }
    }

    $error = "Usuario o contraseña incorrectos.";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo htmlspecialchars(DASHBOARD_TITLE); ?></title>

<style>

body{
margin:0;
background:#101820;
font-family:Arial,Helvetica,sans-serif;
color:#fff;
}

.login{
width:380px;
max-width:90%;
margin:100px auto;
background:#1e2933;
padding:25px;
border-radius:10px;
box-shadow:0 0 12px rgba(0,0,0,.5);
box-sizing:border-box;
}

h2{
text-align:center;
}

h3{
text-align:center;
font-weight:normal;
}

input{
width:100%;
padding:10px;
margin:10px 0;
box-sizing:border-box;
}

button{
width:100%;
padding:12px;
background:#1b5e20;
color:#fff;
border:none;
cursor:pointer;
font-size:16px;
}

button:hover{
background:#2e7d32;
}

.error{
color:#ff5555;
text-align:center;
}

</style>

</head>

<body>

<div class="login">

<h2>FRN Panamá Network</h2>

<h3>Panel de Administración</h3>

<?php if ($error !== ""): ?>

<p class="error">
<?php echo htmlspecialchars($error); ?>
</p>

<?php endif; ?>

<form method="post">

<input
type="text"
name="usuario"
placeholder="Usuario"
autocomplete="username"
required>

<input
type="password"
name="password"
placeholder="Contraseña"
autocomplete="current-password"
required>

<button type="submit">
Iniciar sesión
</button>

</form>

</div>

</body>

</html>
