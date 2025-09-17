<?php
require_once 'config.php';
require_once 'templates/header.php';

// Überprüfe, ob eine Angebots-ID über die URL übergeben wurde
if (!isset($_GET['id']) || empty(trim($_GET['id']))) {
    header("location: offers");
    exit;
}

$offer_id = trim($_GET['id']);

// SQL-Abfrage, um Angebotsdetails und Kundeninformationen abzurufen
$sql_offer = "SELECT offers.*, customers.company_name, customers.contact_person, customers.street, customers.zip, customers.city, customers.country
              FROM offers
              JOIN customers ON offers.customer_id = customers.id
              WHERE offers.id = ?";
if ($stmt_offer = mysqli_prepare($link, $sql_offer)) {
    mysqli_stmt_bind_param($stmt_offer, "i", $param_id);
    $param_id = $offer_id;
    if (mysqli_stmt_execute($stmt_offer)) {
        $result_offer = mysqli_stmt_get_result($stmt_offer);
        if (mysqli_num_rows($result_offer) == 1) {
            $offer = mysqli_fetch_assoc($result_offer);
        } else {
            echo "Angebot nicht gefunden.";
            exit;
        }
    }
}
mysqli_stmt_close($stmt_offer);

// SQL-Abfrage, um alle Positionen des Angebots abzurufen
$sql_items = "SELECT * FROM offer_items WHERE offer_id = ?";
$result_items = null;
if ($stmt_items = mysqli_prepare($link, $sql_items)) {
    mysqli_stmt_bind_param($stmt_items, "i", $param_id);
    $param_id = $offer_id;
    if (mysqli_stmt_execute($stmt_items)) {
        $result_items = mysqli_stmt_get_result($stmt_items);
    }
}
mysqli_stmt_close($stmt_items);
?>

<div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md print:shadow-none print:p-0">
    <header class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Angebot #<?php echo htmlspecialchars($offer['offer_number']); ?></h1>
            <p class="text-gray-600">Datum: <?php echo date("d.m.Y", strtotime($offer['offer_date'])); ?></p>
        </div>
        <div class="text-right">
            <h2 class="text-xl font-semibold text-gray-800"><?php echo htmlspecialchars($offer['company_name']); ?></h2>
            <p class="text-gray-600"><?php echo htmlspecialchars($offer['street']); ?></p>
            <p class="text-gray-600"><?php echo htmlspecialchars($offer['zip'] . ' ' . $offer['city']); ?></p>
            <p class="text-gray-600"><?php echo htmlspecialchars($offer['country']); ?></p>
            <p class="text-gray-600 mt-2">z.Hd. von <?php echo htmlspecialchars($offer['contact_person']); ?></p>
        </div>
    </header>

    <div class="mb-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Positionen</h3>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Beschreibung
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Menge
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Einzelpreis
                    </th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Gesamt
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (mysqli_num_rows($result_items) > 0) {
                    while ($item = mysqli_fetch_assoc($result_items)) { ?>
                        <tr>
                            <td class='px-6 py-4 whitespace-pre-wrap text-sm font-medium text-gray-900'><?php echo htmlspecialchars($item['description']); ?></td>
                            <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>€ <?php echo number_format($item['unit_price'], 2, ',', '.'); ?></td>
                            <td class='px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right'>€ <?php echo number_format($item['total_price'], 2, ',', '.'); ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr><td colspan="4" class="px-6 py-4 text-sm text-gray-500 text-center">Keine Positionen gefunden.</td></tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-900">Gesamtbetrag</td>
                    <td class="px-6 py-4 text-right font-bold text-lg text-gray-900">€ <?php echo number_format($offer['total_amount'], 2, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="print:hidden flex justify-between items-center mt-8">
        <a href="offers" class="py-2 px-4 bg-gray-200 text-gray-800 rounded-md shadow-sm hover:bg-gray-300">Zurück zur Übersicht</a>
        <button onclick="window.print()" class="py-2 px-4 bg-blue-600 text-white rounded-md shadow-sm hover:bg-blue-700">Angebot drucken</button>
    </div>
</div>

<?php
mysqli_close($link);
require_once 'templates/footer.php';
?>
