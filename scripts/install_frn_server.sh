#!/bin/bash

set -e

FRN_DIR="/opt/frnserver"
FRN_URL="https://freeradionetwork.de/assets/files/FRN_Server.zip"

TMP_DIR="/tmp/frn-server-install"
ZIP_FILE="/tmp/FRN_Server.zip"

echo "======================================"
echo " Instalando FRN Server"
echo "======================================"

echo
echo "[1/7] Preparando directorios..."

mkdir -p "$FRN_DIR"
mkdir -p "$FRN_DIR/logs"
mkdir -p "$FRN_DIR/acl"

rm -rf "$TMP_DIR"
mkdir -p "$TMP_DIR"

rm -f "$ZIP_FILE"

echo
echo "[2/7] Descargando FRN_Server.zip..."

wget -O "$ZIP_FILE" "$FRN_URL"

if [ ! -s "$ZIP_FILE" ]; then
    echo "ERROR: No se pudo descargar FRN_Server.zip"
    exit 1
fi

echo "Descarga correcta."

echo
echo "[3/7] Descomprimiendo en directorio temporal..."

unzip -q "$ZIP_FILE" -d "$TMP_DIR"

echo
echo "[4/7] Localizando FRN_Server.jar..."

JAR_PATH=$(find "$TMP_DIR" -type f -name "FRN_Server.jar" | head -n 1)

if [ -z "$JAR_PATH" ]; then
    echo "ERROR: FRN_Server.jar no encontrado."
    exit 1
fi

echo "Encontrado:"
echo "$JAR_PATH"

cp "$JAR_PATH" "$FRN_DIR/FRN_Server.jar"

echo
echo "[5/7] Instalando archivos originales del servidor..."

EXAMPLE_PATH=$(find "$TMP_DIR" -type f -name "server_example.properties" | head -n 1)

if [ -n "$EXAMPLE_PATH" ]; then
    cp "$EXAMPLE_PATH" "$FRN_DIR/server_example.properties"
    echo "server_example.properties instalado."
else
    echo "AVISO: server_example.properties no encontrado."
fi


# ----------------------------------------------------------
# FRN utiliza log4j_example.xml en el paquete original.
# El servidor se ejecuta utilizando el archivo log4j.xml.
# ----------------------------------------------------------

LOG4J_EXAMPLE_PATH=$(find "$TMP_DIR" -type f -name "log4j_example.xml" | head -n 1)

if [ -n "$LOG4J_EXAMPLE_PATH" ]; then

    cp "$LOG4J_EXAMPLE_PATH" "$FRN_DIR/log4j.xml"

    echo "log4j_example.xml encontrado."
    echo "Instalado como:"
    echo "$FRN_DIR/log4j.xml"

else

    echo "ERROR: log4j_example.xml no encontrado."
    echo
    echo "Contenido del paquete descargado:"
    find "$TMP_DIR" -maxdepth 2 -type f | sort
    echo
    exit 1

fi


echo
echo "[6/7] Preparando estructura..."

mkdir -p "$FRN_DIR/logs"
mkdir -p "$FRN_DIR/acl"

chmod 755 "$FRN_DIR/FRN_Server.jar"
chmod 644 "$FRN_DIR/server_example.properties"
chmod 644 "$FRN_DIR/log4j.xml"

echo
echo "[7/7] Limpiando archivos temporales..."

rm -rf "$TMP_DIR"
rm -f "$ZIP_FILE"

echo
echo "======================================"
echo " FRN Server instalado correctamente"
echo "======================================"

echo
echo "Archivos principales:"

ls -lh "$FRN_DIR/FRN_Server.jar"
ls -lh "$FRN_DIR/server_example.properties"
ls -lh "$FRN_DIR/log4j.xml"

echo
echo "server.properties será generado posteriormente"
echo "por install.sh a partir de la plantilla."

echo
