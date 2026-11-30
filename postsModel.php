<?php

// VAD: Den här klassen hanterar alla inlägg i JSON-filen.
// VARFÖR: Index.php kan då arbeta med routes och formulär.
// HUR: Metoderna bygger på lärarens modell för JSON-data.
class Posts
{
    // VAD: Läs alla sparade inlägg.
    // VARFÖR: Startsidan behöver kunna visa dem.
    // HUR: JSON-text omvandlas till en vanlig PHP-array.
    public static function getAll()
    {
        $text = file_get_contents('posts.json');
        $posts = json_decode($text, true);

        if (!is_array($posts)) {
            return [];
        }

        return $posts;
    }


    // VAD: Spara hela listan med inlägg.
    // VARFÖR: Ändringar ska finnas kvar efter att sidan laddas om.
    // HUR: json_encode gör om PHP-arrayen till JSON-text.
    private static function saveAll($posts)
    {
        file_put_contents(
            'posts.json',
            json_encode($posts, JSON_PRETTY_PRINT)
        );
    }


    // VAD: Skapa ett nytt inlägg.
    // VARFÖR: En inloggad användare ska kunna lägga till innehåll.
    // HUR: Vi läser listan, lägger till en post och sparar listan igen.
    public static function create($title, $text, $uid, $image = '')
    {
        $posts = self::getAll();

        $post = [
            'id' => uniqid(),
            'title' => $title,
            'text' => $text,
            'uid' => $uid,
            // VAD: Spara den uppladdade bildfilens sökväg som text.
            // VARFÖR: HTML-sidan behöver sökvägen för att visa bilden.
            // HUR: Vi använder samma array och JSON-lagring som för titel och text.
            'image' => $image
        ];

        $posts[] = $post;

        self::saveAll($posts);
    }


    // VAD: Ta bort ett inlägg med ett visst id.
    // VARFÖR: Inlägg ska kunna raderas av den som skapade dem.
    // HUR: Vi sparar alla andra inlägg i en ny array.
    public static function delete($id, $uid)
    {
        $posts = self::getAll();
        $newPosts = [];
        $deleted = false;

        foreach ($posts as $post) {

            // VAD: Matcha både inläggets id och ägarens id.
            // VARFÖR: Ingen ska radera någon annans inlägg.
            // HUR: Endast andra inlägg läggs i den nya listan.
            if ($post['id'] === $id && $post['uid'] === $uid) {
                $deleted = true;
            } else {
                $newPosts[] = $post;
            }
        }

        if ($deleted) {
            self::saveAll($newPosts);
        }

        return $deleted;
    }
}
