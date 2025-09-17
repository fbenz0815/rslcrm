<?php
require_once 'config.php';
require_once 'templates/header.php';
?>

<header class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-800">Willkommen, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
    <p class="text-gray-600">Sie sind angemeldet.</p>
</header>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="bg-indigo-600 text-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold">Angebote erstellt</h3>
        <p class="text-4xl font-extrabold mt-2">12</p>
    </div>
    <div class="bg-green-600 text-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold">Aktive Kunden</h3>
        <p class="text-4xl font-extrabold mt-2">5</p>
    </div>
    <div class="bg-yellow-500 text-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold">Anfragen</h3>
        <p class="text-4xl font-extrabold mt-2">3</p>
    </div>
</div>
<div class="mt-8 bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Letzte Aktivitäten</h3>
    <ul class="space-y-4 text-gray-600">
        <li>Angebot #23-456 für Firma Mustermann erstellt.</li>
        <li>Neuer Kunde, Baufirma Schmitz, hinzugefügt.</li>
        <li>Anfrage von Herrn Müller bearbeitet.</li>
    </ul>
</div>

<?php
require_once 'templates/footer.php';
?>
