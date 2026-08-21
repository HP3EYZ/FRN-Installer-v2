<?php

include_once "auth.php";

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo DASHBOARD_TITLE; ?></title>


<style>

body{

margin:0;
background:#101820;
font-family:Arial,Helvetica,sans-serif;
color:white;

}


.header{

background:#1b5e20;
padding:25px;
text-align:center;

}


.header h1{

margin:0;
font-size:32px;

}


.container{

width:95%;
max-width:1200px;
margin:30px auto;

}



.grid{

display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:25px;

}



.card{

background:#1e2933;
padding:25px;
border-radius:12px;
text-align:center;
box-shadow:0 0 12px rgba(0,0,0,.5);

}



.card h3{

font-size:22px;
margin-top:0;

}



.card p{

color:#ccc;

}



.button{

display:block;
margin-top:15px;
padding:14px;

background:#2e7d32;

color:white;
text-decoration:none;

border-radius:8px;

font-weight:bold;

transition:.3s;

}



.button:hover{

background:#43a047;

transform:scale(1.03);

}



.dashboard{

background:#1565c0;

}



.dashboard:hover{

background:#1976d2;

}



.warning{

background:#37474f;

}



.footer{

text-align:center;
margin-top:40px;
color:#aaa;

}


</style>


</head>


<body>



<div class="header">

<h1>FRN Panamá Network</h1>

<h2>Panel de Administración</h2>

<p>Administrador: HP3EYZ</p>

</div>



<div class="container">


<div class="grid">



<div class="card">

<h3>🎙 Salas FRN</h3>

<p>
Administración de salas,
propietarios y configuración TOT.
</p>


<a class="button" href="salas.php">
Administrar Salas
</a>

</div>





<div class="card">

<h3>🚫 ACL</h3>

<p>
Control de acceso mediante listas ACL.
</p>


<a class="button" href="acl.php">
Administrar ACL
</a>


</div>





<div class="card">

<h3>🖥 Servidor FRN</h3>

<p>
Estado y parámetros del servidor.
</p>


<a class="button" href="server.php">
Administrar Servidor
</a>


</div>





<div class="card">

<h3>📄 Logs</h3>

<p>
Visualización de registros del sistema.
</p>


<a class="button" href="logs.php">
Ver Logs
</a>


</div>





<div class="card">

<h3>📊 Estadísticas</h3>

<p>
Las estadísticas avanzadas serán integradas al Dashboard principal.
</p>


<a class="button warning" href="estadisticas.php">
Vista actual
</a>


</div>





<div class="card">

<h3>🌐 CrossLink</h3>

<p>
Módulo reservado para desarrollo futuro.
</p>


<a class="button warning" href="crosslink.php">
Abrir módulo
</a>


</div>





<div class="card">

<h3>📡 Dashboard FRN</h3>

<p>
Monitor principal de la red.
</p>


<a class="button dashboard" href="../index.php">
Ir al Dashboard
</a>


</div>





<div class="card">

<h3>🚪 Sesión</h3>

<p>
Cerrar sesión administrativa.
</p>


<a class="button" href="logout.php">
Cerrar sesión
</a>


</div>



</div>



<div class="footer">

FRN Panamá Network<br>
Panel Administrativo v1.0<br>
HP3EYZ

</div>



</div>


</body>

</html>
