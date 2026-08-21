#!/bin/bash

set -e

echo "=========================================="
echo " FRN Panamá Network - Instalador"
echo "=========================================="
echo

if [ "$EUID" -ne 0 ]; then
    echo "ERROR: Este instalador debe ejecutarse como root."
    exit 1
fi

PROJECT_PATH="/root/FRN-Installer-v2"
FRN_PATH="/opt/frnserver"
ACL_PATH="$FRN_PATH/acl"
PANEL_PATH="/var/www/html/admin"

TEMPLATE="$PROJECT_PATH/files/server.properties.template"
SERVICE_FILE="$PROJECT_PATH/systemd/frnserver.service"
INSTALL_SERVER="$PROJECT_PATH/scripts/install_frn_server.sh"

PANEL_USERS_FILE="$ACL_PATH/PanelUsers.xml"

echo "[1/7] Verificando archivos del proyecto..."

if [ ! -f "$TEMPLATE" ]; then
    echo "ERROR: No existe:"
    echo "$TEMPLATE"
    exit 1
fi

if [ ! -f "$SERVICE_FILE" ]; then
    echo "ERROR: No existe:"
    echo "$SERVICE_FILE"
    exit 1
fi

if [ ! -f "$INSTALL_SERVER" ]; then
    echo "ERROR: No existe:"
    echo "$INSTALL_SERVER"
    exit 1
fi

echo "OK."

echo
echo "[2/7] Preparando directorios..."

mkdir -p "$FRN_PATH"
mkdir -p "$ACL_PATH"
mkdir -p "$PANEL_PATH"

echo "OK."

echo
echo "[3/7] Instalando FRN Server..."

bash "$INSTALL_SERVER"

echo
echo "FRN Server instalado."

echo
echo "[4/7] Creando server.properties..."

if [ -f "$FRN_PATH/server.properties" ]; then

    echo
    echo "Ya existe:"
    echo "$FRN_PATH/server.properties"
    echo

    read -rp "¿Desea reemplazarlo con la plantilla? [s/N]: " RESPUESTA

    if [[ "$RESPUESTA" =~ ^[sS]$ ]]; then
        cp "$TEMPLATE" "$FRN_PATH/server.properties"
        echo "server.properties reemplazado."
    else
        echo "Se conserva el server.properties existente."
    fi

else

    cp "$TEMPLATE" "$FRN_PATH/server.properties"
    echo "server.properties creado."

fi

chmod 644 "$FRN_PATH/server.properties"

echo
echo "[5/7] Configurando usuario del Panel de Administración..."
echo

read -rp "Usuario del Panel: " PANEL_USER

while [ -z "$PANEL_USER" ]; do
    echo "El usuario no puede estar vacío."
    read -rp "Usuario del Panel: " PANEL_USER
done

echo

read -rsp "Contraseña del Panel: " PANEL_PASS
echo

while [ -z "$PANEL_PASS" ]; do
    echo "La contraseña no puede estar vacía."
    read -rsp "Contraseña del Panel: " PANEL_PASS
    echo
done

echo

read -rsp "Repita la contraseña: " PANEL_PASS_CONFIRM
echo

while [ "$PANEL_PASS" != "$PANEL_PASS_CONFIRM" ]; do

    echo
    echo "Las contraseñas no coinciden."
    echo

    read -rsp "Contraseña del Panel: " PANEL_PASS
    echo

    read -rsp "Repita la contraseña: " PANEL_PASS_CONFIRM
    echo

done

echo
echo "Creando PanelUsers.xml..."

cat > "$PANEL_USERS_FILE" <<XML
<?xml version="1.0" encoding="UTF-8"?>
<PanelUsers>
    <User>
        <Username>$PANEL_USER</Username>
        <Password>$PANEL_PASS</Password>
        <disabled>false</disabled>
    </User>
</PanelUsers>
XML

chmod 600 "$PANEL_USERS_FILE"
chown root:root "$PANEL_USERS_FILE"

echo "PanelUsers.xml creado."

echo
echo "[6/7] Instalando servicio systemd..."

cp "$SERVICE_FILE" /etc/systemd/system/frnserver.service

chmod 644 /etc/systemd/system/frnserver.service

systemctl daemon-reload
systemctl enable frnserver.service

echo "Servicio instalado y habilitado."

echo
echo "[7/7] Verificación final..."
echo

echo "FRN Server:"
ls -lh "$FRN_PATH/FRN_Server.jar"

echo
echo "Configuración:"
ls -lh "$FRN_PATH/server.properties"

echo
echo "Credenciales del Panel:"
ls -lh "$PANEL_USERS_FILE"

echo
echo "Servicio:"
systemctl is-enabled frnserver.service

echo
echo "=========================================="
echo " INSTALACIÓN PREPARADA CORRECTAMENTE"
echo "=========================================="
echo

echo "Panel:"
echo "  Usuario: $PANEL_USER"

echo
echo "Archivos principales:"
echo "  $FRN_PATH/FRN_Server.jar"
echo "  $FRN_PATH/server.properties"
echo "  $FRN_PATH/acl/PanelUsers.xml"
echo "  /etc/systemd/system/frnserver.service"

echo
echo "IMPORTANTE:"
echo
echo "Este instalador NO crea FRNPasswd.xml."
echo "FRNPasswd.xml pertenece al sistema de usuarios"
echo "del FRN Server y permanece independiente."
echo

echo "Para iniciar el servidor:"
echo
echo "  systemctl start frnserver"
echo

echo "Para comprobar el estado:"
echo
echo "  systemctl status frnserver"
echo

echo "=========================================="
