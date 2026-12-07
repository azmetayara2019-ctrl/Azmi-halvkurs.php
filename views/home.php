<?php include('start.php'); ?>

<h2>Alla inlägg</h2>
<p>Inspirerad av Pinterest</p>

<div class="posts">
    <?php
    $posts = Posts::getAll();

    foreach ($posts as $post):
    ?>
        <article class="post">

            <?php if (!empty($post['image'])): ?>
                <img src="<?php App::out($post['image']); ?>" alt="Bild till inlägget">
            <?php endif; ?>

            <h3><?php App::out($post['title']); ?></h3>
            <p><?php App::out($post['text']); ?></p>

            <?php if (!empty($_SESSION['uid']) && $_SESSION['uid'] == $post['uid']): ?>
                <form action="/posts/delete/<?php echo $post['id']; ?>" method="post">
                    <button type="submit">Ta bort</button>
                </form>
            <?php endif; ?>

        </article>
    <?php endforeach; ?>
</div>

<?php include('end.php'); ?>
