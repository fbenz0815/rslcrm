<?php
// Datenbankverbindungsinformationen
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'd0447c97');
define('DB_PASSWORD', 'QXRmkRcELkL6QUWjkySQ');
define('DB_NAME', 'd0447c97');

// Versuche, eine Verbindung zur MySQL-Datenbank herzustellen
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Prüfe die Verbindung
if($link === false){
    die("FEHLER: Konnte keine Verbindung zur Datenbank herstellen. " . mysqli_connect_error());
}
?>
