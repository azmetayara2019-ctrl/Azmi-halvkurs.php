<?php include('start.php'); ?>

<h2>Registrera</h2>

<!-- VAD: Formulär för en ny användare. VARFÖR: Vi behöver e-post och lösenord. -->
<!-- HUR: POST skickar formulärfälten till /register i index.php. -->
<form action="/register" method="post">

    <label for="email">E-post</label>
    <input id="email" type="email" name="email" required>

    <label for="password">Lösenord (minst 8 tecken)</label>
    <input id="password" type="password" name="password" minlength="8" required>

    <button type="submit">Registrera</button>

</form>

<?php include('end.php'); ?>
