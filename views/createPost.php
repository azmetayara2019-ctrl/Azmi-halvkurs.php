<?php include('start.php'); ?>

<h2>Skapa ett inlägg</h2>

<!-- VAD: Formulär för titel, text och en valfri bild från datorn. -->
<!-- VARFÖR: Vi ska kunna skapa ett inlägg med egen bildfil. -->
<!-- HUR: enctype behövs för att skicka filer med POST till PHP. -->
<form action="/posts" method="post" enctype="multipart/form-data">

    <label for="title">Titel</label>
    <input id="title" type="text" name="title" required>

    <label for="text">Text</label>
    <textarea id="text" name="text" required></textarea>

    <!-- VAD: Välj en bildfil som redan finns på din dator. -->
    <!-- VARFÖR: Bilden ska kunna laddas upp, inte bara länkas. -->
    <!-- HUR: type="file" skickar en bild som PHP hittar i $_FILES. -->
    <label for="image">Välj bild (frivilligt)</label>
    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
    <p class="hint">JPG, PNG eller WebP. Högst 10 MB. Om bilden inte fungerar, prova ett inlägg utan bild.</p>

    <button type="submit">Spara inlägg</button>

</form>

<?php include('end.php'); ?>
