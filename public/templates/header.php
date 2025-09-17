<?php
// Session starten, falls noch nicht geschehen
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sicherheitsprüfung: Prüfen, ob der Benutzer eingeloggt ist, andernfalls zur Login-Seite weiterleiten
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SAAS Projekt</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="/dist/output.css" rel="stylesheet">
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
                <a href="/dashboard" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">
                    Dashboard
                </a>
                <a href="/customers" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white bg-gray-700">
                    Kunden
                </a>
                <a href="/offers" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white bg-gray-700">
                    Angebote
                </a>
                <a href="/inventory" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white bg-gray-700">
                    Inventar
                </a>
                <a href="/categories" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">
                    Kategorien
                </a>
                <a href="/logout" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white mt-auto">
                    Logout
                </a>
            </nav>
        </div>
        <div class="flex-1 p-10 overflow-auto">
