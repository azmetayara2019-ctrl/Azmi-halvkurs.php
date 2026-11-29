<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitt halvkursprojekt</title>

    <!-- VAD: Enkel CSS gör sidan tydligare. VARFÖR: Inläggen ska vara lättlästa. -->
    <!-- HUR: Jag använder style.css på samma sätt som i lärarens exempel. -->
    <style>
        <?php include('style.css'); ?>
    </style>
</head>

<body>

    <header>
        <h1>Min anslagstavla</h1>

        <!-- VAD: Menyn länkar till våra routes. VARFÖR: Vi ska kunna byta sida. -->
        <!-- HUR: href innehåller den adress som står i index.php. -->
        <nav>
            <a href="/">Hem</a>

            <?php if (empty($_SESSION['auth'])): ?>
                <a href="/register">Registrera</a>
                <a href="/login">Logga in</a>
            <?php else: ?>
                <a href="/posts/create">Skapa inlägg</a>
                <a href="/logout">Logga ut</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

        <?php
        // VAD: Läs eventuellt felmeddelande eller meddelande ur querystring.
        // VARFÖR: Användaren behöver veta om något lyckades eller misslyckades.
        // HUR: App::out skriver texten säkert och skyddar mot XSS.
        if (!empty($_GET['error'])) {
            echo '<p class="message">';
            App::out($_GET['error']);
            echo '</p>';
        }

        if (!empty($_GET['message'])) {
            echo '<p class="message">';
            App::out($_GET['message']);
            echo '</p>';
        }
        ?>
