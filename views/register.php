<?php include('start.php'); ?>

<h2>Registrera</h2>

<form action="/register" method="post">
    <input type="email" name="email" placeholder="E-post" required>
    <input type="password" name="password" placeholder="Lösenord (minst 8 tecken)" minlength="8" required>
    <button type="submit">Registrera</button>
</form>

<?php include('end.php'); ?>
