<?php
// Fehleranzeige für die Fehlersuche aktivieren
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
require_once 'templates/header.php';

// Überprüfe, ob eine Angebots-ID übergeben wurde
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Fehler: Keine Angebots-ID angegeben.");
}

$offer_id = $_GET['id'];

// Variablen für das Formular initialisieren
$customer_id = $offer_number = $offer_date = $valid_until = "";
$offer_items = [];
$error = "";
$success = "";

// Kunden aus der Datenbank abrufen (für das Dropdown)
$sql_customers = "SELECT id, company_name FROM customers ORDER BY company_name ASC";
$result_customers = mysqli_query($link, $sql_customers);

// ======================================================================
// FORMULARVERARBEITUNG BEIM ABSENDEN
// ======================================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Eingaben aus dem Formular holen
    $customer_id = trim($_POST['customer_id']);
    $offer_number = trim($_POST['offer_number']);
    $offer_date = trim($_POST['offer_date']);
    $valid_until = trim($_POST['valid_until']);
    $items = json_decode($_POST['offer_items'], true);

    if (empty($customer_id) || empty($offer_number) || empty($offer_date)) {
        $error = "Kunde, Angebotsnummer und Datum sind Pflichtfelder.";
    } else {
        // Transaktion starten, um die Datenintegrität zu sichern
        mysqli_begin_transaction($link);
        try {
            // Gesamtsumme neu berechnen
            $total_amount = 0;
            foreach ($items as $item) {
                $total_amount += $item['total_price'];
            }

            // Angebot in der offers-Tabelle aktualisieren
            $sql_offer = "UPDATE offers SET customer_id = ?, offer_number = ?, offer_date = ?, valid_until = ?, total_amount = ? WHERE id = ?";
            if ($stmt_offer = mysqli_prepare($link, $sql_offer)) {
                mysqli_stmt_bind_param($stmt_offer, "isssdi", $param_customer_id, $param_offer_number, $param_offer_date, $param_valid_until, $param_total_amount, $param_offer_id);
                $param_customer_id = $customer_id;
                $param_offer_number = $offer_number;
                $param_offer_date = $offer_date;
                $param_valid_until = $valid_until;
                $param_total_amount = $total_amount;
                $param_offer_id = $offer_id;
                if (!mysqli_stmt_execute($stmt_offer)) {
                    throw new Exception("Fehler beim Aktualisieren des Angebots: " . mysqli_stmt_error($stmt_offer));
                }
            } else {
                throw new Exception("Fehler beim Vorbereiten des Angebots-Statements: " . mysqli_error($link));
            }
            mysqli_stmt_close($stmt_offer);

            // Bestehende Positionen löschen
            $sql_delete_items = "DELETE FROM offer_items WHERE offer_id = ?";
            if ($stmt_delete = mysqli_prepare($link, $sql_delete_items)) {
                mysqli_stmt_bind_param($stmt_delete, "i", $offer_id);
                if (!mysqli_stmt_execute($stmt_delete)) {
                    throw new Exception("Fehler beim Löschen der alten Positionen: " . mysqli_stmt_error($stmt_delete));
                }
            } else {
                throw new Exception("Fehler beim Vorbereiten des Lösch-Statements: " . mysqli_error($link));
            }
            mysqli_stmt_close($stmt_delete);

            // Neue Positionen in die offer_items-Tabelle einfügen
            $sql_item = "INSERT INTO offer_items (offer_id, description, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)";
            if ($stmt_item = mysqli_prepare($link, $sql_item)) {
                foreach ($items as $item) {
                    mysqli_stmt_bind_param($stmt_item, "isidd", $param_offer_id, $param_description, $param_quantity, $param_unit_price, $param_total_price);
                    $param_offer_id = $offer_id;
                    $param_description = $item['description'];
                    $param_quantity = $item['quantity'];
                    $param_unit_price = $item['unit_price'];
                    $param_total_price = $item['total_price'];
                    if (!mysqli_stmt_execute($stmt_item)) {
                        throw new Exception("Fehler beim Hinzufügen der Position: " . mysqli_stmt_error($stmt_item));
                    }
                }
            } else {
                throw new Exception("Fehler beim Vorbereiten des Positionen-Statements: " . mysqli_error($link));
            }
            mysqli_stmt_close($stmt_item);

            // Transaktion abschließen
            mysqli_commit($link);
            $success = "Angebot erfolgreich aktualisiert!";
        } catch (Exception $e) {
            mysqli_rollback($link);
            $error = $e->getMessage();
        }
    }
} else {
    // ======================================================================
    // DATEN LADEN BEIM ERSTEN AUFRUF DER SEITE
    // ======================================================================
    $sql_offer = "SELECT * FROM offers WHERE id = ?";
    if ($stmt_offer = mysqli_prepare($link, $sql_offer)) {
        mysqli_stmt_bind_param($stmt_offer, "i", $offer_id);
        mysqli_stmt_execute($stmt_offer);
        $result = mysqli_stmt_get_result($stmt_offer);
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $customer_id = $row['customer_id'];
            $offer_number = $row['offer_number'];
            $offer_date = $row['offer_date'];
            $valid_until = $row['valid_until'];
        } else {
            $error = "Angebot nicht gefunden.";
        }
        mysqli_stmt_close($stmt_offer);
    }

    $sql_items = "SELECT * FROM offer_items WHERE offer_id = ?";
    if ($stmt_items = mysqli_prepare($link, $sql_items)) {
        mysqli_stmt_bind_param($stmt_items, "i", $offer_id);
        mysqli_stmt_execute($stmt_items);
        $result_items = mysqli_stmt_get_result($stmt_items);
        while ($row_item = mysqli_fetch_assoc($result_items)) {
            $offer_items[] = $row_item;
        }
        mysqli_stmt_close($stmt_items);
    }
}
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Angebot bearbeiten</h1>
    <a href="offers.php" class="py-2 px-4 bg-gray-200 text-gray-800 rounded-md shadow-sm hover:bg-gray-300">
        Zurück zur Übersicht
    </a>
</header>

<div class="bg-white p-6 rounded-lg shadow-md">
    <?php if (!empty($success)): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form id="offerForm" action="edit_offer.php?id=<?php echo htmlspecialchars($offer_id); ?>" method="post">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="customer_id" class="block text-sm font-medium text-gray-700">Kunde</label>
                <select name="customer_id" id="customer_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    <option value="">Kunde auswählen</option>
                    <?php
                    if (mysqli_num_rows($result_customers) > 0) {
                        while ($row = mysqli_fetch_assoc($result_customers)) {
                            $selected = ($row['id'] == $customer_id) ? 'selected' : '';
                            echo "<option value='" . htmlspecialchars($row['id']) . "' " . $selected . ">" . htmlspecialchars($row['company_name']) . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div>
                <label for="offer_number" class="block text-sm font-medium text-gray-700">Angebotsnummer</label>
                <input type="text" name="offer_number" id="offer_number" required value="<?php echo htmlspecialchars($offer_number); ?>"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="offer_date" class="block text-sm font-medium text-gray-700">Angebotsdatum</label>
                <input type="date" name="offer_date" id="offer_date" required value="<?php echo htmlspecialchars($offer_date); ?>"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="valid_until" class="block text-sm font-medium text-gray-700">Gültig bis</label>
                <input type="date" name="valid_until" id="valid_until" value="<?php echo htmlspecialchars($valid_until); ?>"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
        </div>

        <h3 class="text-2xl font-semibold text-gray-800 mt-8 mb-4">Positionen</h3>

        <div class="p-6 bg-gray-50 rounded-lg">
            <label for="product_search" class="block text-sm font-medium text-gray-700">Produkt suchen (Artikelnummer oder Name)</label>
            <div class="mt-1 flex rounded-md shadow-sm">
                <input type="text" id="product_search" placeholder="z.B. 1001 oder Gaming-PC" class="flex-1 block w-full px-3 py-2 border border-gray-300 rounded-l-md focus:ring-indigo-500 focus:border-indigo-500">
                <button type="button" id="search_button" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-r-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Suchen
                </button>
            </div>
            <div id="search-results-container" class="mt-4 border border-gray-300 rounded-md p-4 hidden">
                <div id="search-results" class="space-y-2"></div>
                <div id="no-results" class="text-center text-gray-500 italic hidden">Keine Produkte gefunden.</div>
            </div>
        </div>

        <div id="items-container" class="mt-6">
            </div>

        <button type="button" id="addItemBtn" class="py-2 px-4 bg-gray-200 text-gray-800 rounded-md shadow-sm hover:bg-gray-300 mt-4">
            Manuelle Position hinzufügen
        </button>

        <div class="mt-8">
            <h4 class="text-xl font-semibold text-gray-800 text-right">Gesamtsumme: <span id="total_amount_display">€ 0,00</span></h4>
        </div>

        <input type="hidden" name="offer_items" id="offer_items_input">

        <div class="mt-8 flex justify-end">
            <button type="submit" class="py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Angebot speichern
            </button>
        </div>
    </form>
</div>

<?php require_once 'templates/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productSearchInput = document.getElementById('product_search');
        const searchButton = document.getElementById('search_button');
        const searchResultsContainer = document.getElementById('search-results-container');
        const searchResults = document.getElementById('search-results');
        const noResultsMessage = document.getElementById('no-results');
        const addItemBtn = document.getElementById('addItemBtn');
        const itemsContainer = document.getElementById('items-container');
        const totalAmountDisplay = document.getElementById('total_amount_display');
        const offerItemsInput = document.getElementById('offer_items_input');

        let items = [];
        let itemCounter = 0;

        function updateTotals() {
            let totalAmount = 0;
            items.forEach(item => {
                totalAmount += item.total_price;
            });
            totalAmountDisplay.textContent = '€ ' + totalAmount.toFixed(2).replace('.', ',');
            offerItemsInput.value = JSON.stringify(items);
        }

        function createItemRow(data = {}) {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-6 gap-4 items-center mb-4 p-4 border rounded-md relative bg-white';
            row.dataset.id = itemCounter++;

            const description = data.description || '';
            const quantity = data.quantity || 1;
            const unitPrice = data.unit_price || 0;
            const totalPrice = data.total_price || 0;

            row.innerHTML = `
                <div class="col-span-3">
                    <label class="block text-sm font-medium text-gray-700 sr-only">Beschreibung</label>
                    <input type="text" placeholder="Beschreibung" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm item-description-input" value="${description}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 sr-only">Menge</label>
                    <input type="number" placeholder="Menge" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm item-quantity-input" min="1" value="${quantity}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 sr-only">Einzelpreis</label>
                    <input type="number" placeholder="Einzelpreis" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm item-unit-price-input" step="0.01" min="0" value="${unitPrice}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 sr-only">Gesamt</label>
                    <p class="w-full px-3 py-2 text-gray-500 font-bold item-total-display">€ ${totalPrice.toFixed(2).replace('.', ',')}</p>
                </div>
                <button type="button" class="absolute top-2 right-2 text-red-500 hover:text-red-700 remove-item-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm6 0a1 1 0 012 0v6a1 1 0 11-2 0V8z" clip-rule="evenodd" />
                    </svg>
                </button>
            `;

            itemsContainer.appendChild(row);

            const descriptionInput = row.querySelector('.item-description-input');
            const quantityInput = row.querySelector('.item-quantity-input');
            const unitPriceInput = row.querySelector('.item-unit-price-input');
            const totalDisplay = row.querySelector('.item-total-display');
            const removeBtn = row.querySelector('.remove-item-btn');

            function calculateItemTotal() {
                const qty = parseFloat(quantityInput.value) || 0;
                const price = parseFloat(unitPriceInput.value) || 0;
                const total = qty * price;
                totalDisplay.textContent = '€ ' + total.toFixed(2).replace('.', ',');

                const itemIndex = items.findIndex(i => i.id == row.dataset.id);
                if(itemIndex > -1) {
                    items[itemIndex].description = descriptionInput.value;
                    items[itemIndex].quantity = qty;
                    items[itemIndex].unit_price = price;
                    items[itemIndex].total_price = total;
                }
                updateTotals();
            }

            descriptionInput.addEventListener('input', calculateItemTotal);
            quantityInput.addEventListener('input', calculateItemTotal);
            unitPriceInput.addEventListener('input', calculateItemTotal);
            removeBtn.addEventListener('click', () => {
                row.remove();
                items = items.filter(item => item.id != row.dataset.id);
                updateTotals();
            });

            // Initialisierung
            items.push({
                id: row.dataset.id,
                description: descriptionInput.value,
                quantity: parseFloat(quantityInput.value),
                unit_price: parseFloat(unitPriceInput.value),
                total_price: parseFloat(totalPrice)
            });
            updateTotals();
        }

        searchButton.addEventListener('click', function() {
            const query = productSearchInput.value;
            if (query.length < 2) {
                alert('Bitte geben Sie mindestens 2 Zeichen ein.');
                return;
            }

            fetch(`get_products.php?term=${query}`)
                .then(response => response.json())
                .then(products => {
                    searchResults.innerHTML = '';
                    if (products.length > 0) {
                        products.forEach(product => {
                            const resultItem = document.createElement('div');
                            resultItem.className = 'flex items-center justify-between p-2 border-b border-gray-200 cursor-pointer hover:bg-gray-100';
                            resultItem.innerHTML = `
                                <span><strong>${product.item_number ? product.item_number + ' - ' : ''}</strong>${product.name}</span>
                                <button type="button" class="add-product-btn py-1 px-3 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-xs" data-item='${JSON.stringify(product)}'>
                                    Hinzufügen
                                </button>
                            `;
                            searchResults.appendChild(resultItem);
                        });
                        searchResultsContainer.classList.remove('hidden');
                        noResultsMessage.classList.add('hidden');
                    } else {
                        searchResultsContainer.classList.add('hidden');
                        noResultsMessage.classList.add('hidden');
                    }
                })
                .catch(error => {
                    console.error('Fehler:', error);
                });
        });

        document.body.addEventListener('click', function(event) {
            if (event.target.classList.contains('add-product-btn')) {
                const productData = JSON.parse(event.target.dataset.item);
                createItemRow({
                    description: `${productData.item_number ? productData.item_number + ' - ' : ''}${productData.name}`,
                    quantity: 1,
                    unit_price: productData.unit_price,
                    total_price: productData.unit_price
                });
                searchResultsContainer.classList.add('hidden');
                productSearchInput.value = '';
            }
        });

        // Fügt eine manuelle Position hinzu
        addItemBtn.addEventListener('click', () => createItemRow());

        // Lade die bestehenden Positionen beim Seitenaufruf
        const existingItems = <?php echo json_encode($offer_items); ?>;
        if (existingItems && existingItems.length > 0) {
            existingItems.forEach(item => {
                createItemRow({
                    description: item.description,
                    quantity: parseFloat(item.quantity),
                    unit_price: parseFloat(item.unit_price),
                    total_price: parseFloat(item.total_price)
                });
            });
        }
    });
</script>
