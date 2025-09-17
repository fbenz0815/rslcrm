<?php
// Datenbankverbindungsinformationen
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'd0447c97');
define('DB_PASSWORD', 'QXRmkRcELkL6QUWjkySQ');
define('DB_NAME', 'd0447c97');

// Versuche, eine Verbindung zur MySQL-Datenbank herzustellen
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if($link === false){
    die("FEHLER: Verbindung zur Datenbank fehlgeschlagen. " . mysqli_connect_error());
}

// *** WICHTIGE NEUE ZEILE ***
mysqli_set_charset($link, "utf8mb4");

?>
