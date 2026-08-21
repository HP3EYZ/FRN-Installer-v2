<?php

function leerServerProperties($archivo){

    $cfg=[];
    $lineas=file($archivo, FILE_IGNORE_NEW_LINES);

    foreach($lineas as $linea){

        if(trim($linea)=="" || substr(trim($linea),0,1)=="#"){
            continue;
        }

        if(strpos($linea,"=")!==false){

            list($k,$v)=explode("=",$linea,2);

            $cfg[trim($k)]=trim($v);

        }

    }

    return $cfg;

}

function guardarServerProperties($archivo,$lineas){

    $tmp="/tmp/server.properties.new";

    file_put_contents(
        $tmp,
        implode("\n",$lineas)."\n"
    );

    exec(
        "/bin/bash -c '/usr/bin/sudo /usr/local/bin/frn-edit-properties.sh < ".$tmp."'"
    );

}

function actualizarPropiedad(&$lineas,$clave,$valor){

    $encontrada=false;

    foreach($lineas as &$linea){

        $t=ltrim($linea,"#");

        if(strpos($t,$clave."=")===0){

            $linea=$clave."=".$valor;
            $encontrada=true;

        }

    }

    if(!$encontrada){

        $lineas[]=$clave."=".$valor;

    }

}
