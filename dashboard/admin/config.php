<?php

session_start();

/*
 * ============================================================
 * FRN Panamá Network
 * Configuración del Panel de Administración
 * ============================================================
 */

/* Archivo exclusivo para usuarios del Panel */
define(
    "PANEL_USERS_FILE",
    "/opt/frnserver/acl/PanelUsers.xml"
);

/* Rutas */
define("FRN_PATH", "/opt/frnserver");
define("CROSSLINK_PATH", "/opt/crosslink");
define("LOG_PATH", "/opt/frnserver/logs");

/* Datos */
define("DATA_PATH", "/var/www/html/data");

/* Dashboard */
define(
    "DASHBOARD_TITLE",
    "FRN Panamá Network - Panel de Administración"
);

?>
