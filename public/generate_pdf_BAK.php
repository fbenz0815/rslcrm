<?php
// Fehleranzeige für die Fehlersuche aktivieren
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
require_once 'dompdf/autoload.inc.php'; // Dompdf-Bibliothek einbinden

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Fehler: Keine Angebots-ID angegeben.");
}

$offer_id = $_GET['id'];

// SQL-Abfrage, um Angebotsdetails und Kundendaten abzurufen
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

// HTML-Inhalt des PDFs generieren
ob_start(); // Startet die Ausgabepufferung
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Angebot Nr. <?php echo htmlspecialchars($offer_data['offer_number']); ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.6; }
        .container { width: 90%; margin: 0 auto; }
        .header, .footer { text-align: center; margin-bottom: 20px; }
        .logo { max-width: 150px; }
        .details, .address { float: left; width: 45%; margin-bottom: 20px; }
        .address { float: right; }
        .clear { clear: both; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; }
        .total-row { text-align: right; font-weight: bold; }
        .total-row td { border-top: 3px solid #000; }
        .footer { margin-top: 40px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ANGEBOT</h1>
        </div>

        <div class="address">
            <p><strong>RSL Computer Solutions</strong></p>
            <p>Musterstraße 1</p>
            <p>47111 Musterstadt</p>
            <p>E-Mail: info@rsl.de</p>
        </div>

        <div class="details">
            <p><strong>Kunde:</strong></p>
            <p><?php echo htmlspecialchars($offer_data['company_name']?? ''); ?></p>
            <p><?php echo htmlspecialchars($offer_data['contact_person'] ?? ''); ?></p>
            <p><?php echo htmlspecialchars($offer_data['address'] ?? ''); ?></p>
            <p><?php echo htmlspecialchars($offer_data['zip_code'] . ' ' . $offer_data['city'] ?? ''); ?></p>
        </div>
        <div class="clear"></div>

        <p><strong>Angebotsnummer:</strong> <?php echo htmlspecialchars($offer_data['offer_number']); ?></p>
        <p><strong>Angebotsdatum:</strong> <?php echo date("d.m.Y", strtotime($offer_data['offer_date'])); ?></p>
        <p><strong>Gültig bis:</strong> <?php echo $offer_data['valid_until'] ? date("d.m.Y", strtotime($offer_data['valid_until'])) : ''; ?></p>

        <table class="table">
            <thead>
                <tr>
                    <th>Beschreibung</th>
                    <th>Menge</th>
                    <th>Einzelpreis</th>
                    <th>Gesamt</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($offer_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['description']); ?></td>
                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td>€ <?php echo number_format($item['unit_price'], 2, ',', '.'); ?></td>
                        <td>€ <?php echo number_format($item['total_price'], 2, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3">Gesamtsumme:</td>
                    <td>€ <?php echo number_format($offer_data['total_amount'], 2, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>

        <p style="margin-top: 20px;">
            Wir danken Ihnen für Ihre Anfrage und freuen uns auf Ihre baldige Rückmeldung.
        </p>

        <div class="footer">
            <p>Ihr RSL Computer Solutions Team</p>
        </div>
    </div>
</body>
</html>

<?php
$html = ob_get_clean(); // Holt den gepufferten HTML-Inhalt

// Dompdf initialisieren
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true); // falls externe Bilder oder Stylesheets verwendet werden

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');

// Wichtig für Umlaute und Sonderzeichen
$dompdf->set_option('defaultFont', 'DejaVu Sans');

// Rendern des HTML als PDF
$dompdf->render();

// Ausgabe des generierten PDFs an den Browser
$dompdf->stream("Angebot_" . $offer_data['offer_number'] . ".pdf", array("Attachment" => false));
?>
