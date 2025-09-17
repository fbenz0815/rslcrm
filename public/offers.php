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
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                  <tr>
                      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                          <?php echo htmlspecialchars($row['offer_number']); ?>
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                          <?php echo htmlspecialchars($row['company_name']); ?>
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                          <?php echo htmlspecialchars($row['offer_date']); ?>
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                          € <?php echo number_format($row['total_amount'], 2, ',', '.'); ?>
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                          <a href="view_offer.php?id=<?php echo $row['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-2">Ansehen</a>
                          <a href="generate_pdf.php?id=<?php echo $row['id']; ?>" class="text-green-600 hover:text-green-900 mr-2" target="_blank">PDF</a>
                          <a href="edit_offer.php?id=<?php echo $row['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-2">Bearbeiten</a>
                          <a href="delete_offer.php?id=<?php echo $row['id']; ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Sind Sie sicher, dass Sie dieses Angebot löschen möchten?');">Löschen</a>
                      </td>
                  </tr>
              <?php endwhile; ?>
          </tbody>
    </table>
</div>

<?php
require_once 'templates/footer.php';
?>
