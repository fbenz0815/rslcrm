<?php
// Datenbankverbindung einbinden
require_once 'config.php';
// Header-Template einbinden (mit automatischer Sicherheitsprüfung)
require_once 'templates/header.php';

// Wir ändern den Titel dynamisch
echo "<script>document.title = 'Kundenübersicht | SAAS Projekt';</script>";
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Kundenübersicht</h1>
    <a href="add_customer" class="py-2 px-4 bg-indigo-600 text-white rounded-md shadow-sm hover:bg-indigo-700">
        Neuen Kunden hinzufügen
    </a>
</header>

<div class="bg-white p-6 rounded-lg shadow-md">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Firmenname
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Kontaktperson
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    E-Mail
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Telefon
                </th>
                <th scope="col" class="relative px-6 py-3">
                    <span class="sr-only">Aktionen</span>
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php
            // Alle Kunden aus der Datenbank abrufen
            $sql = "SELECT id, company_name, contact_person, email, phone FROM customers ORDER BY company_name ASC";
            $result = mysqli_query($link, $sql);

            if (mysqli_num_rows($result) > 0) {
                // Daten jeder Zeile ausgeben
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900'>
    <a href='view_customer?id=" . $row['id'] . "' class='text-indigo-600 hover:text-indigo-900'>" . htmlspecialchars($row['company_name']) . "</a>
</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . htmlspecialchars($row['contact_person']) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . htmlspecialchars($row['phone']) . "</td>";
                    echo "<td class='px-6 py-4 whitespace-nowrap text-right text-sm font-medium'>";
                    echo "<a href='edit_customer?id=" . $row['id'] . "' class='text-indigo-600 hover:text-indigo-900 mr-4'>Bearbeiten</a>";
                    echo "<a href='delete_customer?id=" . $row['id'] . "' class='text-red-600 hover:text-red-900'>Löschen</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='px-6 py-4 text-sm text-gray-500 text-center'>Keine Kunden gefunden.</td></tr>";
            }

            // Verbindung schließen
            mysqli_close($link);
            ?>
        </tbody>
    </table>
</div>

<?php
// Footer-Template einbinden
require_once 'templates/footer.php';
?>
