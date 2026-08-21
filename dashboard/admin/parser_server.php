
<?php

include_once "lib_serverproperties.php";

$config=leerServerProperties("/opt/frnserver/server.properties");

$rooms=[];

for($i=1;$i<=99;$i++){

    $idx=sprintf("%02d",$i);

    if(isset($config["net".$idx])){

        $rooms[]=[

            "id"=>$idx,

            "nombre"=>$config["net".$idx],

            "enable"=>$config["net".$idx."_enable"] ?? "no",

            "owner"=>$config["net".$idx."_owner"] ?? "",

            "tot"=>$config["net".$idx."_tot"] ?? "",

            "speech"=>$config["net".$idx."_speechpause_msg"] ?? ""

        ];

    }

}

?>
