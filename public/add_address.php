<?php
require_once 'config.php';
require_once 'templates/header.php';

// Überprüfe, ob eine Kunden-ID über die URL übergeben wurde
if (!isset($_GET['customer_id']) || empty(trim($_GET['customer_id']))) {
    header("location: customers");
    exit;
}

$customer_id = trim($_GET['customer_id']);
$company_name = "";

// Kundenname abrufen, um ihn im Formular anzuzeigen
$sql_customer = "SELECT company_name FROM customers WHERE id = ?";
if ($stmt_customer = mysqli_prepare($link, $sql_customer)) {
    mysqli_stmt_bind_param($stmt_customer, "i", $param_id);
    $param_id = $customer_id;
    if (mysqli_stmt_execute($stmt_customer)) {
        $result_customer = mysqli_stmt_get_result($stmt_customer);
        if (mysqli_num_rows($result_customer) == 1) {
            $customer = mysqli_fetch_assoc($result_customer);
            $company_name = $customer['company_name'];
        } else {
            echo "Kunde nicht gefunden.";
            exit;
        }
    }
}
mysqli_stmt_close($stmt_customer);

// Variablen initialisieren
$type = $street = $zip = $city = $country = "";
$error = "";
$success = "";

// Überprüfe, ob das Formular gesendet wurde
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Eingaben validieren und säubern
    $customer_id = $_POST['customer_id'];
    $type = trim($_POST['type']);
    $street = trim($_POST['street']);
    $zip = trim($_POST['zip']);
    $city = trim($_POST['city']);
    $country = trim($_POST['country']);

    if (empty($street) || empty($zip) || empty($city)) {
        $error = "Straße, PLZ und Stadt sind Pflichtfelder.";
    } else {
        $sql = "INSERT INTO addresses (customer_id, type, street, zip, city, country) VALUES (?, ?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "isssss", $param_customer_id, $param_type, $param_street, $param_zip, $param_city, $param_country);

            $param_customer_id = $customer_id;
            $param_type = $type;
            $param_street = $street;
            $param_zip = $zip;
            $param_city = $city;
            $param_country = $country;

            if (mysqli_stmt_execute($stmt)) {
                $success = "Adresse erfolgreich hinzugefügt!";
                // Formularfelder leeren
                $type = $street = $zip = $city = $country = "";
            } else {
                $error = "Etwas ist schiefgelaufen. Bitte versuche es später noch einmal.";
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Adresse für <?php echo htmlspecialchars($company_name); ?> hinzufügen</h1>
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

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>?customer_id=<?php echo $customer_id; ?>" method="post">
        <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer_id); ?>">

        <div class="mb-4">
            <label for="type" class="block text-sm font-medium text-gray-700">Adresstyp</label>
            <select name="type" id="type" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                <option value="billing">Rechnung</option>
                <option value="shipping">Versand</option>
                <option value="project">Projekt</option>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <label for="street" class="block text-sm font-medium text-gray-700">Straße <span class="text-red-500">*</span></label>
                <input type="text" name="street" id="street" required value="<?php echo htmlspecialchars($street); ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="zip" class="block text-sm font-medium text-gray-700">PLZ <span class="text-red-500">*</span></label>
                <input type="text" name="zip" id="zip" required value="<?php echo htmlspecialchars($zip); ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="city" class="block text-sm font-medium text-gray-700">Stadt <span class="text-red-500">*</span></label>
                <input type="text" name="city" id="city" required value="<?php echo htmlspecialchars($city); ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div class="md:col-span-2 lg:col-span-3">
                <label for="country" class="block text-sm font-medium text-gray-700">Land</label>
                <input type="text" name="country" id="country" value="<?php echo htmlspecialchars($country); ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit" class="py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Adresse speichern
            </button>
        </div>
    </form>
</div>

<?php
require_once 'templates/footer.php';
?>
