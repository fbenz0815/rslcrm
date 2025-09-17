<?php
// Binde die Datenbankverbindung ein
require_once 'config.php';

// Überprüfe, ob das Formular gesendet wurde
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validierung der Eingabe
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Bitte fülle alle Felder aus.";
    } else {
        // Überprüfe, ob Benutzername oder E-Mail bereits existieren
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $param_username, $param_email);
            $param_username = $username;
            $param_email = $email;

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);

                if (mysqli_stmt_num_rows($stmt) > 0) {
                    $error = "Dieser Benutzername oder diese E-Mail-Adresse existiert bereits.";
                } else {
                    // Passwort hashen, bevor es in der Datenbank gespeichert wird
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    // Füge den neuen Benutzer in die Datenbank ein
                    $sql_insert = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                    if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
                        mysqli_stmt_bind_param($stmt_insert, "sss", $param_username, $param_email, $param_password);
                        $param_username = $username;
                        $param_email = $email;
                        $param_password = $hashed_password;

                        if (mysqli_stmt_execute($stmt_insert)) {
                            // Erfolgreiche Registrierung, leite den Benutzer weiter
                            header("location: login.php");
                            exit();
                        } else {
                            $error = "Etwas ist schief gelaufen. Bitte versuche es später noch einmal.";
                        }
                    }
                }
            }
        }
    }
}
?>

<?php if (isset($error)) { ?>
    <p class="text-center text-red-500 my-4"><?php echo $error; ?></p>
<?php } ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrierung | SAAS Projekt</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="./dist/output.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-6">Registrieren</h2>

        <form action="register.php" method="POST">
            <div class="mb-4">
                <label for="username" class="block text-sm font-medium text-gray-700">Benutzername</label>
                <input type="text" name="username" id="username" required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">E-Mail Adresse</label>
                <input type="email" name="email" id="email" required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700">Passwort</label>
                <input type="password" name="password" id="password" required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>
            <button type="submit"
                    class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Registrieren
            </button>
        </form>
        <p class="mt-4 text-center text-sm text-gray-600">
            Schon registriert? <a href="login.php" class="font-medium text-indigo-600 hover:text-indigo-500">Jetzt einloggen</a>
        </p>
    </div>

</body>
</html>
