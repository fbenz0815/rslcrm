<?php
require_once 'config.php';
require_once 'templates/header.php';

$error = "";
$success = "";

// Kategorie hinzufügen
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_name = trim($_POST['category_name']);

    if (empty($category_name)) {
        $error = "Kategoriename darf nicht leer sein.";
    } else {
        $sql = "INSERT INTO product_categories (name) VALUES (?)";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_name);
            $param_name = $category_name;
            if (mysqli_stmt_execute($stmt)) {
                $success = "Kategorie erfolgreich hinzugefügt!";
            } else {
                $error = "Fehler: Kategorie existiert bereits oder ein Fehler ist aufgetreten.";
            }
        }
        mysqli_stmt_close($stmt);
    }
}

// Kategorien abrufen
$sql_select = "SELECT * FROM product_categories ORDER BY name ASC";
$result_select = mysqli_query($link, $sql_select);
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Kategorien verwalten</h1>
</header>

<div class="bg-white p-6 rounded-lg shadow-md mb-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Neue Kategorie hinzufügen</h2>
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
    <form action="categories" method="post" class="flex gap-4">
        <input type="text" name="category_name" placeholder="Name der Kategorie" class="flex-1 block px-3 py-2 border border-gray-300 rounded-md shadow-sm">
        <button type="submit" class="py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
            Hinzufügen
        </button>
    </form>
</div>

<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Bestehende Kategorien</h2>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Kategoriename
                </th>
                <th scope="col" class="relative px-6 py-3">
                    <span class="sr-only">Aktionen</span>
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php
            if (mysqli_num_rows($result_select) > 0) {
                while ($row = mysqli_fetch_assoc($result_select)) {
                    echo "<tr>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900'>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-right text-sm font-medium'>";
                    echo "<a href='delete_category?id=" . $row['id'] . "' class='text-red-600 hover:text-red-900'>Löschen</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='2' class='px-6 py-4 text-sm text-gray-500 text-center'>Keine Kategorien gefunden.</td></tr>";
            }
            mysqli_close($link);
            ?>
        </tbody>
    </table>
</div>

<?php
require_once 'templates/footer.php';
?>
