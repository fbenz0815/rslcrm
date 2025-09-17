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
$salutation = $first_name = $last_name = $title = $email = $phone = "";
$error = "";
$success = "";

// Überprüfe, ob das Formular gesendet wurde
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Eingaben validieren und säubern
    $customer_id = $_POST['customer_id'];
    $salutation = trim($_POST['salutation']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $title = trim($_POST['title']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if (empty($first_name) || empty($last_name) || empty($email)) {
        $error = "Vorname, Nachname und E-Mail sind Pflichtfelder.";
    } else {
        $sql = "INSERT INTO contacts (customer_id, salutation, first_name, last_name, title, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "issssss", $param_customer_id, $param_salutation, $param_first_name, $param_last_name, $param_title, $param_email, $param_phone);

            $param_customer_id = $customer_id;
            $param_salutation = $salutation;
            $param_first_name = $first_name;
            $param_last_name = $last_name;
            $param_title = $title;
            $param_email = $email;
            $param_phone = $phone;

            if (mysqli_stmt_execute($stmt)) {
                $success = "Ansprechpartner erfolgreich hinzugefügt!";
                // Formularfelder leeren
                $salutation = $first_name = $last_name = $title = $email = $phone = "";
            } else {
                $error = "Etwas ist schiefgelaufen. Bitte versuche es später noch einmal.";
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Ansprechpartner für <?php echo htmlspecialchars($company_name); ?> hinzufügen</h1>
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

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="salutation" class="block text-sm font-medium text-gray-700">Anrede</label>
                <select name="salutation" id="salutation" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="Herr">Herr</option>
                    <option value="Frau">Frau</option>
                    <option value="Divers">Divers</option>
                </select>
            </div>
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Titel</label>
                <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($title); ?>" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700">Vorname <span class="text-red-500">*</span></label>
                <input type="text" name="first_name" id="first_name" required value="<?php echo htmlspecialchars($first_name); ?>" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700">Nachname <span class="text-red-500">*</span></label>
                <input type="text" name="last_name" id="last_name" required value="<?php echo htmlspecialchars($last_name); ?>" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">E-Mail <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($email); ?>" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Telefon</label>
                <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($phone); ?>" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit" class="py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Ansprechpartner speichern
            </button>
        </div>
    </form>
</div>

<?php
require_once 'templates/footer.php';
?>
