<?php
// Session starten
session_start();

// Prüfen, ob der Benutzer eingeloggt ist, andernfalls zur Login-Seite weiterleiten
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Datenbankverbindung einbinden
require_once 'config.php';

// Variablen initialisieren
$company_name = $contact_person = $email = $phone = $street = $zip = $city = $country = "";
$error = "";
$success = "";

// Überprüfe, ob das Formular gesendet wurde
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Eingaben validieren und säubern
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
        // SQL-Abfrage vorbereiten
        $sql = "INSERT INTO customers (company_name, contact_person, email, phone, street, zip, city, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssssssss", $param_company_name, $param_contact_person, $param_email, $param_phone, $param_street, $param_zip, $param_city, $param_country);

            // Parameter binden
            $param_company_name = $company_name;
            $param_contact_person = $contact_person;
            $param_email = $email;
            $param_phone = $phone;
            $param_street = $street;
            $param_zip = $zip;
            $param_city = $city;
            $param_country = $country;

            if (mysqli_stmt_execute($stmt)) {
                $success = "Kunde erfolgreich hinzugefügt!";
                // Formularfelder leeren
                $company_name = $contact_person = $email = $phone = $street = $zip = $city = $country = "";
            } else {
                $error = "Etwas ist schiefgelaufen. Bitte versuche es später noch einmal.";
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunde hinzufügen | SAAS Projekt</title>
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
                <a href="dashboard.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">
                    Dashboard
                </a>
                <a href="customers.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white bg-gray-700">
                    Kunden
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">
                    Angebote
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">
                    Inventar
                </a>
                <a href="logout.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white mt-auto">
                    Logout
                </a>
            </nav>
        </div>

        <div class="flex-1 p-10 overflow-auto">
            <header class="flex justify-between items-center mb-6">
                <h1 class="text-4xl font-bold text-gray-800">Neuen Kunden hinzufügen</h1>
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

                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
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
                        <button type="submit" class="py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Kunden speichern
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
