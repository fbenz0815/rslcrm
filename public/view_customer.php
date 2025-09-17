<?php
require_once 'config.php';
require_once 'templates/header.php';

// Überprüfe, ob eine Kunden-ID über die URL übergeben wurde
if (!isset($_GET['id']) || empty(trim($_GET['id']))) {
    header("location: customers");
    exit;
}

$customer_id = trim($_GET['id']);

// SQL-Abfrage, um die Kunden-Stammdaten abzurufen
$sql_customer = "SELECT * FROM customers WHERE id = ?";
if ($stmt_customer = mysqli_prepare($link, $sql_customer)) {
    mysqli_stmt_bind_param($stmt_customer, "i", $param_id);
    $param_id = $customer_id;
    if (mysqli_stmt_execute($stmt_customer)) {
        $result_customer = mysqli_stmt_get_result($stmt_customer);
        if (mysqli_num_rows($result_customer) == 1) {
            $customer = mysqli_fetch_assoc($result_customer);
        } else {
            echo "Kunde nicht gefunden.";
            exit;
        }
    }
}
mysqli_stmt_close($stmt_customer);

// SQL-Abfrage, um alle Adressen des Kunden abzurufen
$sql_addresses = "SELECT * FROM addresses WHERE customer_id = ?";
$result_addresses = null;
if ($stmt_addresses = mysqli_prepare($link, $sql_addresses)) {
    mysqli_stmt_bind_param($stmt_addresses, "i", $param_id);
    $param_id = $customer_id;
    if (mysqli_stmt_execute($stmt_addresses)) {
        $result_addresses = mysqli_stmt_get_result($stmt_addresses);
    }
}
mysqli_stmt_close($stmt_addresses);

// SQL-Abfrage, um alle Ansprechpartner des Kunden abzurufen
$sql_contacts = "SELECT * FROM contacts WHERE customer_id = ?";
$result_contacts = null;
if ($stmt_contacts = mysqli_prepare($link, $sql_contacts)) {
    mysqli_stmt_bind_param($stmt_contacts, "i", $param_id);
    $param_id = $customer_id;
    if (mysqli_stmt_execute($stmt_contacts)) {
        $result_contacts = mysqli_stmt_get_result($stmt_contacts);
    }
}
mysqli_stmt_close($stmt_contacts);

// Verbindung schließen
mysqli_close($link);
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Kundendetails</h1>
    <a href="customers" class="py-2 px-4 bg-gray-200 text-gray-800 rounded-md shadow-sm hover:bg-gray-300">Zurück zur Übersicht</a>
</header>

<div class="bg-white p-8 rounded-lg shadow-md">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4"><?php echo htmlspecialchars($customer['company_name']); ?></h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-600">
            <div><strong>Kontaktperson:</strong> <?php echo htmlspecialchars($customer['contact_person']); ?></div>
            <div><strong>E-Mail:</strong> <a href="mailto:<?php echo htmlspecialchars($customer['email']); ?>" class="text-blue-500 hover:underline"><?php echo htmlspecialchars($customer['email']); ?></a></div>
            <div><strong>Telefon:</strong> <?php echo htmlspecialchars($customer['phone']); ?></div>
            <div class="md:col-span-2"><strong>Adresse:</strong> <?php echo htmlspecialchars($customer['street'] . ', ' . $customer['zip'] . ' ' . $customer['city'] . ', ' . $customer['country']); ?></div>
        </div>
    </div>

    <hr class="my-6 border-gray-200">

    <div class="mb-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4 flex justify-between items-center">
            Adressen
            <a href="add_address?customer_id=<?php echo $customer['id']; ?>" class="py-1 px-3 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">Adresse hinzufügen</a>
        </h3>
        <?php if (mysqli_num_rows($result_addresses) > 0) { ?>
            <?php while ($address = mysqli_fetch_assoc($result_addresses)) { ?>
                <div class="bg-gray-50 p-4 rounded-lg mb-4 last:mb-0">
                    <div class="font-semibold capitalize mb-2"><?php echo htmlspecialchars($address['type']); ?>-Adresse</div>
                    <div class="text-sm text-gray-600">
                        <p><?php echo htmlspecialchars($address['street']); ?></p>
                        <p><?php echo htmlspecialchars($address['zip'] . ' ' . $address['city']); ?></p>
                        <p><?php echo htmlspecialchars($address['country']); ?></p>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p class="text-gray-500">Keine Adressen gefunden.</p>
        <?php } ?>
    </div>

    <hr class="my-6 border-gray-200">

    <div>
        <h3 class="text-xl font-semibold text-gray-800 mb-4 flex justify-between items-center">
            Ansprechpartner
            <a href="add_contact?customer_id=<?php echo $customer['id']; ?>" class="py-1 px-3 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">Ansprechpartner hinzufügen</a>
        </h3>
        <?php if (mysqli_num_rows($result_contacts) > 0) { ?>
            <?php while ($contact = mysqli_fetch_assoc($result_contacts)) { ?>
                <div class="bg-gray-50 p-4 rounded-lg mb-4 last:mb-0">
                    <div class="font-semibold"><?php echo htmlspecialchars($contact['salutation'] . ' ' . $contact['first_name'] . ' ' . $contact['last_name']); ?></div>
                    <div class="text-sm text-gray-600">
                        <p><strong>Titel:</strong> <?php echo htmlspecialchars($contact['title']); ?></p>
                        <p><strong>E-Mail:</strong> <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="text-blue-500 hover:underline"><?php echo htmlspecialchars($contact['email']); ?></a></p>
                        <p><strong>Telefon:</strong> <?php echo htmlspecialchars($contact['phone']); ?></p>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p class="text-gray-500">Keine Ansprechpartner gefunden.</p>
        <?php } ?>
    </div>
</div>

<?php
mysqli_close($link);
require_once 'templates/footer.php';
?>
