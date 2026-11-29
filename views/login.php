<?php include('start.php'); ?>

<h2>Logga in</h2>

<!-- VAD: Formulär för inloggning. VARFÖR: Vi ska kunna kontrollera kontot. -->
<!-- HUR: POST skickar email och password till /login i index.php. -->
<form action="/login" method="post">

    <label for="email">E-post</label>
    <input id="email" type="email" name="email" required>

    <label for="password">Lösenord</label>
    <input id="password" type="password" name="password" required>

    <button type="submit">Logga in</button>

</form>

<?php include('end.php'); ?>
