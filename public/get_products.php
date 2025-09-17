<?php
require_once 'config.php';

// Setze den Content-Type-Header auf JSON, damit der Browser weiß, dass er JSON-Daten erwartet
header('Content-Type: application/json');

// Hole den Suchbegriff aus der URL
$search_term = isset($_GET['term']) ? trim($_GET['term']) : '';

// SQL-Abfrage, um Produkte basierend auf dem Suchbegriff zu finden
$sql = "SELECT id, item_number, name, unit_price FROM products WHERE name LIKE ? OR item_number LIKE ? ORDER BY name ASC";
$products = [];

if ($stmt = mysqli_prepare($link, $sql)) {
    $param_term = '%' . $search_term . '%';
    mysqli_stmt_bind_param($stmt, "ss", $param_term, $param_term);

    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);

        // Durchlaufe die Ergebnisse und bereite sie für die JSON-Ausgabe vor
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
    mysqli_stmt_close($stmt);
}

// Schließe die Datenbankverbindung
mysqli_close($link);

// Gib die Produktliste als JSON-kodierten String aus
echo json_encode($products);
?>
