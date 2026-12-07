<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitt halvkursprojekt</title>
    <style>
        <?php include('style.css'); ?>
    </style>
</head>
<body>
    <header>
        <h1>mitt Halvkursprojektet inspirerad av Pintrest</h1>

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
        <?php if (!empty($_GET['error'])): ?>
            <p class="message"><?php App::out($_GET['error']); ?></p>
        <?php endif; ?>

        <?php if (!empty($_GET['message'])): ?>
            <p class="message"><?php App::out($_GET['message']); ?></p>
        <?php endif; ?>
