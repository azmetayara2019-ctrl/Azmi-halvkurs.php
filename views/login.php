<?php include('start.php'); ?>

<h2>Logga in</h2>

<form action="/login" method="post">
    <input type="email" name="email" placeholder="E-post" required>
    <input type="password" name="password" placeholder="Lösenord" required>
    <button type="submit">Logga in</button>
</form>

<?php include('end.php'); ?>
