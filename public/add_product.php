<?php
require_once 'config.php';
require_once 'templates/header.php';

// Variablen initialisieren
$item_number = $name = $description = $unit_price = $stock = $category_id = $is_composite = "";
$error = "";
$success = "";

// Kategorien und Produkte aus der Datenbank abrufen
$sql_categories = "SELECT id, name FROM product_categories ORDER BY name ASC";
$result_categories = mysqli_query($link, $sql_categories);

$sql_products = "SELECT id, name, item_number FROM products ORDER BY name ASC";
$result_products = mysqli_query($link, $sql_products);
$all_products = mysqli_fetch_all($result_products, MYSQLI_ASSOC);

// Prüfen, ob das Formular abgeschickt wurde
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Eingaben validieren und bereinigen
    $item_number = trim($_POST['item_number']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $category_id = trim($_POST['category_id']);
    $is_composite = isset($_POST['is_composite']) ? 1 : 0;

    // Beginne eine Datenbank-Transaktion
    mysqli_begin_transaction($link);

    try {
        if ($is_composite == 0) {
            // Einfaches Produkt
            $unit_price = trim($_POST['unit_price']);
            $stock = trim($_POST['stock']);

            if (empty($name) || empty($unit_price) || empty($category_id)) {
                throw new Exception("Name, Preis und Kategorie sind Pflichtfelder.");
            }

            $sql = "INSERT INTO products (item_number, name, description, unit_price, stock, category_id) VALUES (?, ?, ?, ?, ?, ?)";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "sssidi", $param_item_number, $param_name, $param_description, $param_unit_price, $param_stock, $param_category_id);
                $param_item_number = $item_number;
                $param_name = $name;
                $param_description = $description;
                $param_unit_price = $unit_price;
                $param_stock = $stock;
                $param_category_id = $category_id;
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            // Verbundprodukt
            $unit_price = 0; // Preis wird aus Komponenten berechnet
            $stock = 0; // Bestand wird aus Komponenten berechnet
            $components = isset($_POST['components']) ? $_POST['components'] : [];

            if (empty($name) || empty($category_id) || empty($components)) {
                throw new Exception("Name, Kategorie und mindestens eine Komponente sind Pflichtfelder.");
            }

            // Preis des Verbundprodukts basierend auf Komponenten berechnen
            $calculated_price = 0;
            foreach ($components as $component) {
                if (!empty($component['component_id']) && !empty($component['quantity'])) {
                    $sql_comp_price = "SELECT unit_price FROM products WHERE id = ?";
                    if ($stmt_comp_price = mysqli_prepare($link, $sql_comp_price)) {
                        mysqli_stmt_bind_param($stmt_comp_price, "i", $comp_id);
                        $comp_id = $component['component_id'];
                        mysqli_stmt_execute($stmt_comp_price);
                        $result_comp_price = mysqli_stmt_get_result($stmt_comp_price);
                        $comp_price = mysqli_fetch_assoc($result_comp_price)['unit_price'];
                        $calculated_price += $comp_price * $component['quantity'];
                        mysqli_stmt_close($stmt_comp_price);
                    }
                }
            }
            $unit_price = $calculated_price;

            // Schritt 1: Verbundprodukt in die products-Tabelle einfügen
            $sql_product = "INSERT INTO products (item_number, name, description, unit_price, stock, category_id, is_composite) VALUES (?, ?, ?, ?, ?, ?, ?)";
            if ($stmt_product = mysqli_prepare($link, $sql_product)) {
                mysqli_stmt_bind_param($stmt_product, "sssidis", $param_item_number, $param_name, $param_description, $param_unit_price, $param_stock, $param_category_id, $param_is_composite);
                $param_item_number = $item_number;
                $param_name = $name;
                $param_description = $description;
                $param_unit_price = $unit_price;
                $param_stock = $stock;
                $param_category_id = $category_id;
                $param_is_composite = $is_composite;

                if (!mysqli_stmt_execute($stmt_product)) {
                     throw new Exception("Fehler beim Einfügen des Verbundprodukts: " . mysqli_stmt_error($stmt_product));
                }
                $product_id = mysqli_insert_id($link);
            } else {
                throw new Exception("Fehler beim Vorbereiten der Produktabfrage: " . mysqli_error($link));
            }
            mysqli_stmt_close($stmt_product);

            // Schritt 2: Komponenten in die composite_products-Tabelle einfügen
            $sql_composite = "INSERT INTO composite_products (product_id, component_id, quantity) VALUES (?, ?, ?)";
            if ($stmt_composite = mysqli_prepare($link, $sql_composite)) {
                foreach ($components as $component) {
                    if (empty($component['component_id']) || empty($component['quantity'])) {
                        continue;
                    }
                    mysqli_stmt_bind_param($stmt_composite, "iii", $param_product_id, $param_component_id, $param_quantity);
                    $param_product_id = $product_id;
                    $param_component_id = $component['component_id'];
                    $param_quantity = $component['quantity'];

                    if (!mysqli_stmt_execute($stmt_composite)) {
                        throw new Exception("Fehler beim Einfügen der Komponente: " . mysqli_stmt_error($stmt_composite));
                    }
                }
            } else {
                throw new Exception("Fehler beim Vorbereiten der Komponentenabfrage: " . mysqli_error($link));
            }
            mysqli_stmt_close($stmt_composite);
        }

        // Wenn alles erfolgreich war, die Transaktion abschließen
        mysqli_commit($link);
        $success = "Produkt erfolgreich hinzugefügt!";
        // Formularfelder leeren
        $item_number = $name = $description = $unit_price = $stock = $category_id = $is_composite = "";

    } catch (Exception $e) {
        // Bei einem Fehler die Transaktion rückgängig machen
        mysqli_rollback($link);
        $error = "Fehler: " . $e->getMessage();
    }
}
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Neues Produkt hinzufügen</h1>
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

    <form id="productForm" action="add_product" method="post">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="item_number" class="block text-sm font-medium text-gray-700">Artikelnummer / Containernummer</label>
                <input type="text" name="item_number" id="item_number" value="<?php echo htmlspecialchars($item_number); ?>"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700">Kategorie <span class="text-red-500">*</span></label>
                <select name="category_id" id="category_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    <option value="">Kategorie auswählen</option>
                    <?php
                    if (mysqli_num_rows($result_categories) > 0) {
                        while ($row = mysqli_fetch_assoc($result_categories)) {
                            echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['name']) . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="name" class="block text-sm font-medium text-gray-700">Produktname</label>
                <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($name); ?>"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700">Beschreibung</label>
                <textarea name="description" id="description" rows="3"
                          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"><?php echo htmlspecialchars($description); ?></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="inline-flex items-center">
                    <input type="checkbox" id="is_composite_checkbox" name="is_composite" value="1" class="rounded text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-700">Ist dies ein Verbundprodukt?</span>
                </label>
            </div>
        </div>

        <div id="simple-product-fields" class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div>
                <label for="unit_price" class="block text-sm font-medium text-gray-700">Preis</label>
                <input type="number" name="unit_price" id="unit_price" value="<?php echo htmlspecialchars($unit_price); ?>" step="0.01" min="0"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="stock" class="block text-sm font-medium text-gray-700">Lagerbestand</label>
                <input type="number" name="stock" id="stock" value="<?php echo htmlspecialchars($stock); ?>" min="0"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
        </div>

        <div id="composite-product-fields" class="hidden mt-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Komponenten</h3>
            <div id="components-container">
                </div>
            <button type="button" id="addComponentBtn" class="py-2 px-4 bg-gray-200 text-gray-800 rounded-md shadow-sm hover:bg-gray-300 mt-4">
                Komponente hinzufügen
            </button>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit" class="py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Speichern
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isCompositeCheckbox = document.getElementById('is_composite_checkbox');
        const simpleProductFields = document.getElementById('simple-product-fields');
        const compositeProductFields = document.getElementById('composite-product-fields');
        const addComponentBtn = document.getElementById('addComponentBtn');
        const componentsContainer = document.getElementById('components-container');

        // PHP-Daten für JavaScript
        const allProducts = <?php echo json_encode($all_products); ?>;

        function toggleProductType() {
            if (isCompositeCheckbox.checked) {
                simpleProductFields.classList.add('hidden');
                compositeProductFields.classList.remove('hidden');
            } else {
                simpleProductFields.classList.remove('hidden');
                compositeProductFields.classList.add('hidden');
            }
        }

        function addComponentRow() {
            const index = componentsContainer.children.length;
            const componentRow = document.createElement('div');
            componentRow.className = 'grid grid-cols-4 gap-4 items-center mb-4';
            componentRow.innerHTML = `
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 sr-only">Komponente</label>
                    <select name="components[${index}][component_id]" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                        <option value="">Komponente auswählen</option>
                        ${allProducts.map(product => `<option value="${product.id}">${product.item_number ? product.item_number + ' - ' : ''}${product.name}</option>`).join('')}
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 sr-only">Menge</label>
                    <input type="number" name="components[${index}][quantity]" placeholder="Menge" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" min="1">
                </div>
                <div class="flex justify-end">
                    <button type="button" class="remove-component-btn text-red-500 hover:text-red-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm6 0a1 1 0 012 0v6a1 1 0 11-2 0V8z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            `;
            componentsContainer.appendChild(componentRow);

            componentRow.querySelector('.remove-component-btn').addEventListener('click', () => {
                componentRow.remove();
            });
        }

        isCompositeCheckbox.addEventListener('change', toggleProductType);
        addComponentBtn.addEventListener('click', addComponentRow);

        // Initialer Aufruf
        toggleProductType();
    });
</script>

<?php
mysqli_close($link);
require_once 'templates/footer.php';
?>
