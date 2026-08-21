# FRN Installer v2
## Panel de Control de la Red FRN Panamá 2026

Instalador automatizado para desplegar y administrar un servidor
**Free Radio Network (FRN)** basado en Java, junto con su panel web
de administración.

Proyecto desarrollado por **HP3EYZ** para la **Red FRN Panamá**.

---

# 1. Información del proyecto

**Proyecto:** FRN Panamá Network  
**Año:** 2026  
**Desarrollador:** HP3EYZ  
**Versión del instalador:** 2.0  
**Versión del panel de control:** 1.0  

---

# 2. Descripción

Este proyecto proporciona un instalador automatizado para desplegar:

- Servidor FRN basado en Java.
- Panel web de administración.
- Configuración inicial del servidor.
- Configuración inicial de la red FRN.
- Administración posterior de salas desde el Dashboard.
- Servicio `systemd` para ejecución automática.
- Estructura de directorios necesaria para FRN Server.
- Archivos originales proporcionados por FRN Server.

El objetivo es simplificar la instalación de un servidor FRN en
sistemas Debian sin tener que realizar manualmente cada etapa de
configuración.

---

# 3.# FRN Server

El servidor Java utilizado en este proyecto pertenece a:

**Dirk Rasmussen**

Proyecto:

**Free Radio Network (FRN)**

Sitio oficial:

https://freeradionetwork.de/index.html

El paquete oficial FRN Server utilizado por el instalador se obtiene
directamente desde el sitio oficial de Free Radio Network:

https://freeradionetwork.de/assets/files/FRN_Server.zip

Este proyecto **FRN Installer v2** y su panel de administración son
desarrollos independientes realizados por **HP3EYZ** para la
administración de servidores FRN.

El instalador no modifica ni redistribuye el código fuente del
servidor FRN. Durante la instalación descarga el paquete oficial
`FRN_Server.zip` directamente desde el sitio de Free Radio Network.
---

# 4. Compatibilidad

Este proyecto está destinado exclusivamente a **Debian**.

Versiones soportadas:

- Debian 11 Bullseye
- Debian 12 Bookworm
- Debian 13 Trixie

## Arquitecturas

Objetivo principal:

- amd64 / x86_64

Compatibilidad prevista:

- arm64

La compatibilidad con arm64 deberá verificarse específicamente en
el entorno utilizado.

## Entornos

El instalador está diseñado para funcionar en:

- VPS Linux
- Servidores físicos
- Máquinas virtuales

También puede utilizarse en otros entornos Debian para pruebas,
siempre que cumplan los requisitos del sistema.

---

# 5. Requisitos

El servidor Debian debe disponer de:

- Acceso `root` o usuario con privilegios `sudo`.
- Conexión a Internet.
- Dirección IP pública o nombre DNS cuando el servidor vaya a ser
  accesible desde Internet.
- Puerto TCP disponible para FRN Server.
- Espacio suficiente para Java, FRN Server y el Dashboard.

Las siguientes dependencias son instaladas automáticamente:

- Java Runtime Environment
- Apache2
- PHP
- PHP CLI
- PHP XML
- libapache2-mod-php
- sudo
- unzip
- wget

No es necesario instalar Java manualmente.

---

# 6. Instalación

Clonar el proyecto:

    git clone https://github.com/HP3EYZ/FRN-Installer-v2.git

Entrar al directorio:

    cd FRN-Installer-v2

Dar permisos:

    chmod +x install.sh
    chmod +x scripts/*.sh

Ejecutar el instalador:

    ./install.sh

## Importante

El usuario final solamente debe ejecutar:

    ./install.sh

No es necesario ejecutar manualmente:

    scripts/install_frn_server.sh

El script `install_frn_server.sh` es ejecutado automáticamente por
`install.sh`.

---

# 7. Datos solicitados

Durante la instalación se solicitarán los siguientes datos.

## Datos del administrador

    Nombre del operador FRN
    Correo del propietario

## Datos del servidor

    Dirección o IP del servidor
    Puerto del servidor
    Propietario del servidor

## Red inicial

    Nombre de red inicial
    TOT

Si no se introduce un nombre de red:

    World

Si no se introduce un TOT:

    180

---

# 8. Modo inicial

El servidor se instala inicialmente en:

    Standalone

La plantilla contiene:

    standalone=yes

Las configuraciones de SystemManager permanecen comentadas.

El instalador no solicita credenciales de SystemManager.

Si posteriormente el administrador desea utilizar SystemManager,
deberá modificar la configuración de acuerdo con la documentación
correspondiente de FRN.

---

# 9. Configuración server.properties

El archivo de configuración utilizado por el servidor es:

    /opt/frnserver/server.properties

Este archivo se genera a partir de:

    files/server.properties.template

La plantilla conserva la estructura de configuración original de
FRN Server.

Durante la instalación se modifican únicamente los parámetros
necesarios:

    server_addr=
    server_port=
    server_owner=
    default_net=
    net01=
    net01_tot=

El parámetro:

    standalone=yes

permanece activo.

Las líneas correspondientes a SystemManager permanecen comentadas.

---

# 10. server_example.properties

El instalador descarga el archivo original:

    server_example.properties

y lo instala en:

    /opt/frnserver/server_example.properties

Este archivo se conserva como referencia y **no se utiliza como
archivo de configuración personalizado**.

El archivo personalizado es:

    /opt/frnserver/server.properties

Nunca debe confundirse uno con otro.

---

# 11. Estructura inicial de salas

La plantilla FRN proporciona inicialmente:

    net01=World
    net02=Experiments
    net03=Private

Durante la instalación:

    net01

se convierte en el nombre de red inicial elegido por el usuario.

El TOT de `net01` también se configura durante la instalación.

Las demás salas permanecen según la plantilla original.

Posteriormente pueden ser modificadas o eliminadas desde el
Dashboard de administración.

---

# 12. Usuarios del Panel y FRNPasswd.xml

Durante la instalación, `install.sh` solicita al instalador:

    Usuario del Panel
    Contraseña del Panel

Con estos datos se crea:

    /opt/frnserver/acl/PanelUsers.xml

Este archivo se utiliza exclusivamente para la autenticación
del Panel de Administración.

El instalador **no crea `FRNPasswd.xml`**.

`FRNPasswd.xml` corresponde al sistema de usuarios del servidor
FRN y es utilizado por las funciones de administración de usuarios
del Dashboard.

El proyecto no genera automáticamente un nuevo `FRNPasswd.xml`.

Por lo tanto, son archivos independientes:

    PanelUsers.xml
        -> Credenciales del Panel de Administración

    FRNPasswd.xml
        -> Usuarios del servidor FRN

El instalador no mezcla ni sustituye estos dos sistemas.

---

# 13. Instalación de FRN Server

El instalador descarga:

    FRN_Server.zip

desde el sitio oficial de FRN.

El archivo se descarga temporalmente y se descomprime en un directorio
temporal.

Se localizan e instalan:

    FRN_Server.jar
    server_example.properties
    log4j.xml

El servidor queda instalado en:

    /opt/frnserver

---

# 14. Directorio FRN

Estructura básica:

    /opt/frnserver/
    ├── FRN_Server.jar
    ├── server.properties
    ├── server_example.properties
    ├── log4j.xml
    ├── logs/
    └── acl/

---

# 15. Dashboard

El panel web de administración se instala en:

    /var/www/html

Los archivos contenidos en:

    dashboard/

son copiados automáticamente al directorio web.

El Dashboard permite administrar posteriormente las funciones
implementadas por el proyecto, incluyendo la configuración de salas
y otros parámetros del servidor.

---

# 16. Servicio systemd

El instalador instala:

    /etc/systemd/system/frnserver.service

El servicio ejecuta:

    /usr/bin/java -jar /opt/frnserver/FRN_Server.jar

utilizando:

    /opt/frnserver/server.properties

y:

    /opt/frnserver/log4j.xml

El servicio se habilita automáticamente para iniciar junto con
Debian.

---

# 17. Administración del servicio

Consultar estado:

    systemctl status frnserver

Iniciar:

    systemctl start frnserver

Detener:

    systemctl stop frnserver

Reiniciar:

    systemctl restart frnserver

Ver registros en tiempo real:

    journalctl -u frnserver -f

Ver registros completos:

    journalctl -u frnserver --no-pager

Comprobar si está activo:

    systemctl is-active frnserver

Comprobar si inicia automáticamente:

    systemctl is-enabled frnserver

---

# 18. Copia de seguridad

Antes de realizar cambios importantes se recomienda realizar una
copia de seguridad.

Configuración:

    cp /opt/frnserver/server.properties \
       /opt/frnserver/server.properties.bak

Copia completa:

    tar -czf frnserver-backup.tar.gz \
        /opt/frnserver/server.properties \
        /opt/frnserver/acl \
        /opt/frnserver/logs

---

# 19. Actualización

Antes de actualizar FRN Server se recomienda realizar una copia de
seguridad de:

    /opt/frnserver/server.properties
    /opt/frnserver/acl/
    /opt/frnserver/logs/

No se debe sobrescribir `server.properties` con
`server_example.properties`.

El archivo `server_example.properties` debe conservarse como
referencia de la configuración original.

---

# 20. Estructura del proyecto

    FRN-Installer-v2/
    ├── files/
    │   └── server.properties.template
    │
    ├── scripts/
    │   └── install_frn_server.sh
    │
    ├── systemd/
    │   └── frnserver.service
    │
    ├── dashboard/
    │   └── admin/
    │
    ├── install.sh
    └── README.md

---

# 21. Función de install.sh

`install.sh` es el instalador principal.

Realiza:

1. Solicitud de datos del administrador.
2. Solicitud de datos del servidor.
3. Solicitud de la red inicial.
4. Actualización de los repositorios Debian.
5. Instalación de dependencias.
6. Instalación automática de Java.
7. Creación de `/opt/frnserver`.
8. Ejecución automática de `install_frn_server.sh`.
9. Generación de `server.properties`.
10. Instalación del Dashboard.
11. Instalación del servicio systemd.
12. Habilitación del servicio.
13. Inicio del FRN Server.
14. Comprobación del estado del servidor.

---

# 22. Función de install_frn_server.sh

`install_frn_server.sh` es un script interno.

Se encarga de:

1. Descargar `FRN_Server.zip`.
2. Crear un directorio temporal.
3. Descomprimir el paquete.
4. Localizar `FRN_Server.jar`.
5. Instalar `FRN_Server.jar`.
6. Instalar el `server_example.properties` original.
7. Instalar `log4j.xml`.
8. Crear la estructura necesaria.
9. Limpiar los archivos temporales.

No es necesario ejecutarlo manualmente.

---

# 23. Verificación de los scripts

La sintaxis puede comprobarse sin ejecutar la instalación:

    bash -n install.sh

    bash -n scripts/install_frn_server.sh

Estos comandos solamente verifican la sintaxis de Bash.

No ejecutan la instalación.

---

# 24. Resolución de problemas

## El servicio no inicia

Ejecutar:

    systemctl status frnserver

Después:

    journalctl -u frnserver --no-pager

## Comprobar Java

    java -version

## Comprobar FRN Server

    ls -lh /opt/frnserver/FRN_Server.jar

## Comprobar configuración

    cat /opt/frnserver/server.properties

## Comprobar servicio

    systemctl is-enabled frnserver
    systemctl is-active frnserver

---

# 25. Seguridad

El administrador debe configurar correctamente:

- Firewall.
- Puerto TCP de FRN Server.
- DNS cuando corresponda.
- Acceso al Dashboard.
- HTTPS para el acceso web cuando corresponda.

No se recomienda exponer servicios innecesarios a Internet.

---

# 26. Versiones

## v1.0

Primera versión del panel de control.

- Primera versión del Dashboard.
- Instalador inicial de FRN Panamá.
- Configuración automática del servidor.
- Integración inicial con systemd.

## v2.0

Nueva generación del instalador.

- Instalación automatizada de Java.
- Descarga automática de `FRN_Server.zip`.
- Conservación del `server_example.properties` original.
- Generación controlada de `server.properties`.
- Instalación automatizada del servicio systemd.
- Instalación integrada del Dashboard.
- Instalación orientada exclusivamente a Debian.
- Servidor Standalone como configuración inicial.

---

# 27. Proyecto

**FRN Panamá Network**

**Año:** 2026

**Desarrollador:** HP3EYZ

Este proyecto es independiente y tiene como finalidad facilitar el
despliegue y administración de servidores Free Radio Network (FRN).

FRN Server y sus componentes originales pertenecen a sus respectivos
autores.
