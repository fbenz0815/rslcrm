<?php
// Fehleranzeige für die Fehlersuche aktivieren
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Fehler: Keine Angebots-ID angegeben.");
}

$offer_id = $_GET['id'];

// SQL-Abfrage, um Angebotsdetails, Kundendaten und Positionen abzurufen
$sql_offer = "SELECT offers.*, customers.company_name, customers.contact_person, customers.address, customers.zip_code, customers.city
              FROM offers
              INNER JOIN customers ON offers.customer_id = customers.id
              WHERE offers.id = ?";
$offer_data = null;
if ($stmt_offer = mysqli_prepare($link, $sql_offer)) {
    mysqli_stmt_bind_param($stmt_offer, "i", $offer_id);
    mysqli_stmt_execute($stmt_offer);
    $result_offer = mysqli_stmt_get_result($stmt_offer);
    if (mysqli_num_rows($result_offer) > 0) {
        $offer_data = mysqli_fetch_assoc($result_offer);
    }
    mysqli_stmt_close($stmt_offer);
}

// SQL-Abfrage, um die Positionen des Angebots abzurufen
$sql_items = "SELECT * FROM offer_items WHERE offer_id = ?";
$offer_items = [];
if ($stmt_items = mysqli_prepare($link, $sql_items)) {
    mysqli_stmt_bind_param($stmt_items, "i", $offer_id);
    mysqli_stmt_execute($stmt_items);
    $result_items = mysqli_stmt_get_result($stmt_items);
    while ($row = mysqli_fetch_assoc($result_items)) {
        $offer_items[] = $row;
    }
    mysqli_stmt_close($stmt_items);
}

mysqli_close($link);

if (!$offer_data) {
    die("Fehler: Angebot nicht gefunden.");
}

// HTML-Template laden
$html = file_get_contents('templates/offer_pdf_template.html');

// Platzhalter ersetzen
$html = str_replace('{{customer_company}}', htmlspecialchars($offer_data['company_name'] ?? ''), $html);
$html = str_replace('{{customer_contact_person}}', htmlspecialchars($offer_data['contact_person'] ?? ''), $html);
$html = str_replace('{{customer_address}}', htmlspecialchars($offer_data['address'] ?? ''), $html);
$html = str_replace('{{customer_zip_city}}', htmlspecialchars(($offer_data['zip_code'] ?? '') . ' ' . ($offer_data['city'] ?? '')), $html);
$html = str_replace('{{offer_date}}', $offer_data['offer_date'] ? date("d. F Y", strtotime($offer_data['offer_date'])) : '', $html);
$html = str_replace('{{offer_number}}', htmlspecialchars($offer_data['offer_number'] ?? ''), $html);
$html = str_replace('{{valid_until}}', $offer_data['valid_until'] ? date("d. F Y", strtotime($offer_data['valid_until'])) : '', $html);
$html = str_replace('{{total_amount}}', number_format($offer_data['total_amount'], 2, ',', '.'), $html);

// Positions-Zeilen generieren
$item_rows = '';
foreach ($offer_items as $item) {
    $item_rows .= '<tr>';
    $item_rows .= '<td>' . htmlspecialchars($item['description']) . '</td>';
    $item_rows .= '<td>' . htmlspecialchars($item['quantity']) . '</td>';
    $item_rows .= '<td>€ ' . number_format($item['unit_price'], 2, ',', '.') . '</td>';
    $item_rows .= '<td>€ ' . number_format($item['total_price'], 2, ',', '.') . '</td>';
    $item_rows .= '</tr>';
}
$html = str_replace('{{offer_items_table_rows}}', $item_rows, $html);

// Dompdf initialisieren
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

$dompdf->stream("Angebot_" . $offer_data['offer_number'] . ".pdf", array("Attachment" => false));
?>
