<?php include('start.php'); ?>

<h2>Skapa ett inlägg</h2>

<!-- action är adressen som får formuläret. enctype behövs för bilder. -->
<form action="/posts" method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Titel" required>
    <textarea name="text" placeholder="Skriv din text" required></textarea>

    <p>Bild (frivilligt):</p>
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
    <p class="hint">JPG, PNG eller WebP. Högst 10 MB.</p>

    <button type="submit">Spara inlägg</button>
</form>

<?php include('end.php'); ?>
