<?php

// Modellen läser och sparar inlägg i posts.json.
class Posts
{
    public static function getAll()
    {
        $text = file_get_contents('posts.json');
        return json_decode($text, true);
    }

    private static function saveAll($posts)
    {
        file_put_contents('posts.json', json_encode($posts, JSON_PRETTY_PRINT));
    }

    public static function create($title, $text, $uid, $image = '')
    {
        $posts = self::getAll();

        $posts[] = [
            'id' => uniqid(),
            'title' => $title,
            'text' => $text,
            'uid' => $uid,
            'image' => $image
        ];

        self::saveAll($posts);
    }

    public static function delete($id, $uid)
    {
        $posts = self::getAll();

        foreach ($posts as $index => $post) {
            if ($post['id'] == $id && $post['uid'] == $uid) {
                unset($posts[$index]);
                self::saveAll(array_values($posts));
                return true;
            }
        }

        return false;
    }
}
