<?php
// Session starten
session_start();

// Prüfen, ob der Benutzer eingeloggt ist
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Datenbankverbindung einbinden
require_once 'config.php';

// Prüfen, ob eine ID übergeben wurde
if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    // ID des Kunden abrufen
    $id = trim($_GET["id"]);

    // SQL-Abfrage vorbereiten
    $sql = "DELETE FROM customers WHERE id = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);

        $param_id = $id;

        // Abfrage ausführen
        if (mysqli_stmt_execute($stmt)) {
            // Erfolgreich gelöscht, zurück zur Kundenübersicht
            header("location: customers.php");
            exit();
        } else {
            echo "Etwas ist schiefgelaufen. Bitte versuche es später noch einmal.";
        }
    }
    mysqli_stmt_close($stmt);
} else {
    // Wenn keine ID übergeben wurde, leite den Benutzer zurück
    header("location: customers.php");
    exit();
}
// Verbindung schließen
mysqli_close($link);
?>
