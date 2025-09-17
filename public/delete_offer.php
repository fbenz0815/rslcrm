<?php
require_once 'config.php';

if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    $offer_id = trim($_GET['id']);

    // Starte eine Transaktion für sicheres Löschen
    mysqli_begin_transaction($link);
    try {
        // Zuerst die Positionen des Angebots löschen
        $sql_items = "DELETE FROM offer_items WHERE offer_id = ?";
        if ($stmt_items = mysqli_prepare($link, $sql_items)) {
            mysqli_stmt_bind_param($stmt_items, "i", $offer_id);
            if (!mysqli_stmt_execute($stmt_items)) {
                throw new Exception("Fehler beim Löschen der Positionen.");
            }
            mysqli_stmt_close($stmt_items);
        } else {
            throw new Exception("Fehler beim Vorbereiten des Statements für Positionen.");
        }

        // Dann das Hauptangebot löschen
        $sql_offer = "DELETE FROM offers WHERE id = ?";
        if ($stmt_offer = mysqli_prepare($link, $sql_offer)) {
            // Tippfehler korrigiert: mysqli_stmt_bind_param
            mysqli_stmt_bind_param($stmt_offer, "i", $offer_id);
            if (!mysqli_stmt_execute($stmt_offer)) {
                throw new Exception("Fehler beim Löschen des Angebots.");
            }
            mysqli_stmt_close($stmt_offer);
        } else {
            throw new Exception("Fehler beim Vorbereiten des Statements für das Angebot.");
        }

        // Transaktion bestätigen, wenn alles erfolgreich war
        mysqli_commit($link);
    } catch (Exception $e) {
        // Transaktion zurückrollen, wenn ein Fehler auftritt
        mysqli_rollback($link);
        echo "Fehler: " . $e->getMessage();
        // Optional: Hier könntest du eine bessere Fehlermeldung anzeigen
    }
}

// Benutzer zur Angebotsübersicht umleiten
header("Location: offers.php");
exit();
?>
