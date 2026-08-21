<?php

include_once "auth.php";

$xmlFile="/opt/frnserver/acl/FRNPasswd.xml";

$xml=simplexml_load_file($xmlFile);

$id=isset($_GET["id"])?intval($_GET["id"]):0;

if(isset($xml->User[$id])){

    if((string)$xml->User[$id]->disabled=="false"){

        $xml->User[$id]->disabled="true";

    }else{

        $xml->User[$id]->disabled="false";

    }

    $tmp="/tmp/FRNPasswd.xml";

$xml->asXML($tmp);

exec("/usr/bin/sudo /usr/local/bin/frn-save-users.sh ".escapeshellarg($tmp));

unlink($tmp);

}

header("Location: usuarios.php");
exit;

?>
