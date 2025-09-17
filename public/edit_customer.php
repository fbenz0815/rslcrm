<?php
// Session starten
session_start();

// Prüfen, ob der Benutzer eingeloggt ist
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Datenbankverbindung einbinden
require_once 'config.php';

// Variablen initialisieren
$id = $company_name = $contact_person = $email = $phone = $street = $zip = $city = $country = "";
$error = "";

// Prüfe, ob eine ID übergeben wurde
if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    // ID des Kunden abrufen
    $id = trim($_GET["id"]);

    // SQL-Abfrage zum Laden der Kundendaten
    $sql = "SELECT * FROM customers WHERE id = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id;

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                // Daten laden und Variablen füllen
                $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                $company_name = $row['company_name'];
                $contact_person = $row['contact_person'];
                $email = $row['email'];
                $phone = $row['phone'];
                $street = $row['street'];
                $zip = $row['zip'];
                $city = $row['city'];
                $country = $row['country'];
            } else {
                echo "Fehler: Kein Kunde mit dieser ID gefunden.";
                exit;
            }
        }
    }
    mysqli_stmt_close($stmt);
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verarbeitung, wenn das Formular gesendet wurde
    $id = $_POST['id'];
    $company_name = trim($_POST['company_name']);
    $contact_person = trim($_POST['contact_person']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $street = trim($_POST['street']);
    $zip = trim($_POST['zip']);
    $city = trim($_POST['city']);
    $country = trim($_POST['country']);

    if (empty($company_name) || empty($email)) {
        $error = "Firmenname und E-Mail sind Pflichtfelder.";
    } else {
        // SQL-Abfrage zum Aktualisieren der Daten
        $sql = "UPDATE customers SET company_name=?, contact_person=?, email=?, phone=?, street=?, zip=?, city=?, country=? WHERE id=?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssssssssi", $param_company_name, $param_contact_person, $param_email, $param_phone, $param_street, $param_zip, $param_city, $param_country, $param_id);

            $param_company_name = $company_name;
            $param_contact_person = $contact_person;
            $param_email = $email;
            $param_phone = $phone;
            $param_street = $street;
            $param_zip = $zip;
            $param_city = $city;
            $param_country = $country;
            $param_id = $id;

            if (mysqli_stmt_execute($stmt)) {
                // Erfolgreich aktualisiert, zur Kundenübersicht weiterleiten
                header("location: customers");
                exit();
            } else {
                $error = "Etwas ist schiefgelaufen. Bitte versuche es später noch einmal.";
            }
        }
        mysqli_stmt_close($stmt);
    }
} else {
    // Wenn keine ID in der URL, leite zurück
    header("location: customers");
    exit;
}

mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunden bearbeiten | SAAS Projekt</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="./dist/output.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen bg-white shadow-lg">
        <div class="bg-gray-800 text-white w-64 p-6 space-y-6">
            <h2 class="text-3xl font-extrabold text-white text-center">SAAS</h2>
            <nav>
                <a href="dashboard" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">
                    Dashboard
                </a>
                <a href="customers" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white bg-gray-700">
                    Kunden
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">
                    Angebote
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">
                    Inventar
                </a>
                <a href="logout" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white mt-auto">
                    Logout
                </a>
            </nav>
        </div>

        <div class="flex-1 p-10 overflow-auto">
            <header class="flex justify-between items-center mb-6">
                <h1 class="text-4xl font-bold text-gray-800">Kunden bearbeiten</h1>
            </header>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <?php if (!empty($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="edit_customer.php" method="post">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="company_name" class="block text-sm font-medium text-gray-700">Firmenname <span class="text-red-500">*</span></label>
                            <input type="text" name="company_name" id="company_name" required value="<?php echo htmlspecialchars($company_name); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="contact_person" class="block text-sm font-medium text-gray-700">Kontaktperson</label>
                            <input type="text" name="contact_person" id="contact_person" value="<?php echo htmlspecialchars($contact_person); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">E-Mail <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($email); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Telefon</label>
                            <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($phone); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700">Adresse</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-2">
                            <div>
                                <label for="street" class="sr-only">Straße</label>
                                <input type="text" name="street" id="street" placeholder="Straße" value="<?php echo htmlspecialchars($street); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label for="zip" class="sr-only">PLZ</label>
                                <input type="text" name="zip" id="zip" placeholder="PLZ" value="<?php echo htmlspecialchars($zip); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label for="city" class="sr-only">Stadt</label>
                                <input type="text" name="city" id="city" placeholder="Stadt" value="<?php echo htmlspecialchars($city); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div class="md:col-span-2 lg:col-span-3">
                                <label for="country" class="sr-only">Land</label>
                                <input type="text" name="country" id="country" placeholder="Land" value="<?php echo htmlspecialchars($country); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Änderungen speichern
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
