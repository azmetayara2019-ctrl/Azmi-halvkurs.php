<?php
// VAD: Ladda sidans gemensamma topp.
// VARFÖR: Menyn och sidans HTML ska vara samma på alla sidor.
// HUR: start.php öppnar HTML-dokumentet och main.
include('start.php');
?>

<h2>Alla inlägg</h2>
<p>Inspirerad av Pinterest</p>

<div class="posts">

    <?php
    // VAD: Läs alla inlägg från JSON.
    // VARFÖR: Startsidan ska visa den sparade informationen.
    // HUR: getAll() finns i postsModel.php.
    $posts = Posts::getAll();

    // VAD: Gå igenom alla inlägg ett i taget.
    // VARFÖR: Varje inlägg ska få ett eget kort på sidan.
    // HUR: foreach skapar HTML för varje post i arrayen.
    foreach ($posts as $post):
    ?>

        <article class="post">

            <?php
            // VAD: Visa bilden om inlägget har en sparad bild.
            // VARFÖR: Äldre inlägg och inlägg utan bild ska också fungera.
            // HUR: img använder sökvägen som finns i posts.json.
            if (!empty($post['image'])):
            ?>
                <!-- VAD: Visa bilden med img. -->
                <!-- VARFÖR: Den uppladdade bilden ska synas ovanför inläggets titel. -->
                <!-- HUR: App::out skyddar sökvägen när den skrivs ut i HTML. -->
                <img src="<?php App::out($post['image']); ?>" alt="Bild till inlägget">
            <?php endif; ?>

            <!-- VAD: Skriv ut titel och text. VARFÖR: Besökaren ska kunna läsa inlägget. -->
            <!-- HUR: App::out använder htmlspecialchars och skyddar mot XSS. -->
            <h3><?php App::out($post['title']); ?></h3>
            <p><?php App::out($post['text']); ?></p>

            <?php
            // VAD: Visa knappen bara för den som skapade inlägget.
            // VARFÖR: Andra användare ska inte kunna ta bort det.
            // HUR: Jämför inläggets uid med den inloggade användarens id.
            if (
                !empty($_SESSION['uid']) &&
                $_SESSION['uid'] === $post['uid']
            ):
            ?>

                <form action="/posts/delete/<?php echo $post['id']; ?>" method="post">
                    <button type="submit">Ta bort</button>
                </form>

            <?php endif; ?>

        </article>

    <?php endforeach; ?>

</div>

<?php
// VAD: Stäng sidans HTML.
// VARFÖR: Sidan ska vara komplett.
// HUR: end.php stänger main, body och html.
include('end.php');
?>
