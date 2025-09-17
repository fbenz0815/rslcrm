<?php
require_once 'config.php';
require_once 'templates/header.php';

// SQL-Abfrage, um alle Angebote mit dem Namen des Kunden abzurufen
$sql = "SELECT offers.id, offers.offer_number, offers.offer_date, offers.total_amount, offers.status, customers.company_name
        FROM offers
        JOIN customers ON offers.customer_id = customers.id
        ORDER BY offers.created_at DESC";
$result = mysqli_query($link, $sql);
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Angebotsübersicht</h1>
    <a href="add_offer" class="py-2 px-4 bg-indigo-600 text-white rounded-md shadow-sm hover:bg-indigo-700">
        Neues Angebot erstellen
    </a>
</header>

<div class="bg-white p-6 rounded-lg shadow-md">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Angebotsnummer
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Kunde
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Datum
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Gesamt
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Status
                </th>
                <th scope="col" class="relative px-6 py-3">
                    <span class="sr-only">Aktionen</span>
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // Status-Farbe
                    $status_color = 'bg-gray-400';
                    switch ($row['status']) {
                        case 'Sent':
                            $status_color = 'bg-blue-500';
                            break;
                        case 'Accepted':
                            $status_color = 'bg-green-500';
                            break;
                        case 'Rejected':
                            $status_color = 'bg-red-500';
                            break;
                    }
                    echo "<tr>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900'>
                              <a href='view_offer?id=" . $row['id'] . "' class='text-indigo-600 hover:text-indigo-900'>#" . htmlspecialchars($row['offer_number']) . "</a>
                          </td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . htmlspecialchars($row['company_name']) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . date("d.m.Y", strtotime($row['offer_date'])) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>€ " . number_format($row['total_amount'], 2, ',', '.') . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-white'>";
                    echo "<span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium " . $status_color . "'>" . htmlspecialchars($row['status']) . "</span>";
                    echo "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-right text-sm font-medium'>";
                    echo "<a href='#' class='text-indigo-600 hover:text-indigo-900 mr-4'>Bearbeiten</a>";
                    echo "<a href='#' class='text-red-600 hover:text-red-900'>Löschen</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='px-6 py-4 text-sm text-gray-500 text-center'>Keine Angebote gefunden.</td></tr>";
            }

            mysqli_close($link);
            ?>
        </tbody>
    </table>
</div>

<?php
require_once 'templates/footer.php';
?>
