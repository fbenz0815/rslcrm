<?php
// Session starten
session_start();

// Datenbankverbindung einbinden
require_once 'config.php';

// Variablen initialisieren
$email = $password = "";
$error = "";

// Überprüfe, ob das Formular gesendet wurde
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Eingaben validieren
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {
        $error = "Bitte fülle alle Felder aus.";
    } else {
        // SQL-Abfrage vorbereiten
        $sql = "SELECT id, username, password FROM users WHERE email = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);

                // Prüfe, ob die E-Mail existiert
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                    if (mysqli_stmt_fetch($stmt)) {
                        // Prüfe das Passwort mit dem Hash
                        if (password_verify($password, $hashed_password)) {
                            // Passwort korrekt, starte Session
                            session_regenerate_id();
                            $_SESSION['loggedin'] = true;
                            $_SESSION['id'] = $id;
                            $_SESSION['username'] = $username;

                            // Leite zur Dashboard-Seite weiter
                            header("location: dashboard.php");
                            exit();
                        } else {
                            $error = "Das Passwort ist nicht korrekt.";
                        }
                    }
                } else {
                    $error = "Kein Benutzer mit dieser E-Mail-Adresse gefunden.";
                }
            } else {
                $error = "Etwas ist schiefgelaufen. Bitte versuche es später noch einmal.";
            }
        }
        mysqli_stmt_close($stmt);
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
    <title>Login | SAAS Projekt</title>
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
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-6">Login</h2>

        <form action="login.php" method="POST">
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
                Einloggen
            </button>
        </form>
        <p class="mt-4 text-center text-sm text-gray-600">
            Noch nicht registriert? <a href="register.php" class="font-medium text-indigo-600 hover:text-indigo-500">Jetzt registrieren</a>
        </p>
    </div>

</body>
</html>
