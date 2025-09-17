<?php
// Session starten
session_start();

// Alle Session-Variablen zurücksetzen
$_SESSION = array();

// Die Session zerstören
session_destroy();

// Zur Login-Seite weiterleiten
header("location: login.php");
exit;
?>
