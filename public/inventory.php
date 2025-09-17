<?php
require_once 'config.php';
require_once 'templates/header.php';

// SQL-Abfrage, um alle Produkte und Kategorien abzurufen
$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN product_categories c ON p.category_id = c.id ORDER BY p.name ASC";
$result = mysqli_query($link, $sql);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Lagerbestand für Verbundprodukte berechnen
foreach ($products as $key => $product) {
    if ($product['is_composite']) {
        // Komponenten des Verbundprodukts abrufen
        $sql_components = "SELECT cp.quantity, p.stock FROM composite_products cp JOIN products p ON cp.component_id = p.id WHERE cp.product_id = ?";
        if ($stmt_comp = mysqli_prepare($link, $sql_components)) {
            mysqli_stmt_bind_param($stmt_comp, "i", $param_product_id);
            $param_product_id = $product['id'];
            mysqli_stmt_execute($stmt_comp);
            $result_comp = mysqli_stmt_get_result($stmt_comp);
            $components = mysqli_fetch_all($result_comp, MYSQLI_ASSOC);

            $max_buildable = PHP_INT_MAX; // Setze den Startwert auf das Maximum
            if (count($components) > 0) {
                foreach ($components as $component) {
                    $buildable_by_comp = floor($component['stock'] / $component['quantity']);
                    if ($buildable_by_comp < $max_buildable) {
                        $max_buildable = $buildable_by_comp;
                    }
                }
            } else {
                $max_buildable = 0; // Keine Komponenten, also 0 Stück baubar
            }
            $products[$key]['stock'] = $max_buildable;
            mysqli_stmt_close($stmt_comp);
        }
    }
}
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Inventar</h1>
    <a href="add_product" class="py-2 px-4 bg-indigo-600 text-white rounded-md shadow-sm hover:bg-indigo-700">
        Neues Produkt hinzufügen
    </a>
</header>

<div class="bg-white p-6 rounded-lg shadow-md">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Artikelnummer
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Kategorie
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Produktname
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Preis
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Bestand
                </th>
                <th scope="col" class="relative px-6 py-3">
                    <span class="sr-only">Aktionen</span>
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php
            if (count($products) > 0) {
                foreach ($products as $row) {
                    echo "<tr>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900'>" . htmlspecialchars($row['item_number']) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . htmlspecialchars($row['category_name']) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>€ " . number_format($row['unit_price'], 2, ',', '.') . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . htmlspecialchars($row['stock']) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-right text-sm font-medium'>";
                    echo "<a href='edit_product?id=" . $row['id'] . "' class='text-indigo-600 hover:text-indigo-900 mr-4'>Bearbeiten</a>";
                    echo "<a href='delete_product?id=" . $row['id'] . "' class='text-red-600 hover:text-red-900'>Löschen</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='px-6 py-4 text-sm text-gray-500 text-center'>Keine Produkte gefunden.</td></tr>";
            }

            mysqli_close($link);
            ?>
        </tbody>
    </table>
</div>

<?php
require_once 'templates/footer.php';
?>
