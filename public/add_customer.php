<?php
// Fehleranzeige für die Fehlersuche aktivieren
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
require_once 'templates/header.php';

// Variablen initialisieren
$company_name = $contact_person = $address = $zip_code = $city = "";
$company_name_err = $contact_person_err = "";

// Verarbeitung der Formulardaten, wenn das Formular abgeschickt wurde
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Firmenname validieren
    if (empty(trim($_POST["company_name"]))) {
        $company_name_err = "Bitte geben Sie einen Firmennamen an.";
    } else {
        $company_name = trim($_POST["company_name"]);
    }

    // Kontaktdaten validieren
    if (empty(trim($_POST["contact_person"]))) {
        $contact_person_err = "Bitte geben Sie eine Kontaktperson an.";
    } else {
        $contact_person = trim($_POST["contact_person"]);
    }

    // Adresse und Ort
    $address = trim($_POST["address"]);
    $zip_code = trim($_POST["zip_code"]);
    $city = trim($_POST["city"]);


    // Prüfen, ob Fehler vorhanden sind, bevor die Daten in die Datenbank eingefügt werden
    if (empty($company_name_err) && empty($contact_person_err)) {

        $sql = "INSERT INTO customers (company_name, contact_person, address, zip_code, city) VALUES (?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sssss", $param_company_name, $param_contact_person, $param_address, $param_zip_code, $param_city);

            $param_company_name = $company_name;
            $param_contact_person = $contact_person;
            $param_address = $address;
            $param_zip_code = $zip_code;
            $param_city = $city;

            if (mysqli_stmt_execute($stmt)) {
                // Erfolgreich hinzugefügt, Weiterleitung zur Kundenübersicht
                header("location: customers.php");
                exit();
            } else {
                echo "Etwas ist schief gelaufen. Bitte versuchen Sie es später erneut.";
            }

            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($link);
}
?>

<div class="flex-1 p-10 overflow-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Neuen Kunden anlegen</h1>
        <a href="customers.php" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
            Zurück zur Übersicht
        </a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="grid gap-6 mb-6 md:grid-cols-2">
                <div>
                    <label for="company_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Firmenname</label>
                    <input type="text" name="company_name" id="company_name" required value="<?php echo htmlspecialchars($company_name); ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <span class="text-red-500 text-sm"><?php echo $company_name_err; ?></span>
                </div>
                <div>
                    <label for="contact_person" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kontaktperson</label>
                    <input type="text" name="contact_person" id="contact_person" required value="<?php echo htmlspecialchars($contact_person); ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <span class="text-red-500 text-sm"><?php echo $contact_person_err; ?></span>
                </div>
                <div>
                    <label for="address" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Straße & Hausnummer</label>
                    <input type="text" name="address" id="address" value="<?php echo htmlspecialchars($address); ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                </div>
                <div>
                    <label for="zip_code" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">PLZ</label>
                    <input type="text" name="zip_code" id="zip_code" value="<?php echo htmlspecialchars($zip_code); ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                </div>
                <div>
                    <label for="city" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ort</label>
                    <input type="text" name="city" id="city" value="<?php echo htmlspecialchars($city); ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                </div>
            </div>

            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Kunden anlegen
            </button>
        </form>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>
