<?php

session_start();

require_once('router.php');
require_once('response.php');
require_once('postsModel.php');

// Skapa JSON-filer om de saknas.
if (!file_exists('users.json')) {
    file_put_contents('users.json', '[]');
}

if (!file_exists('posts.json')) {
    file_put_contents('posts.json', '[]');
}

// Samma inloggningskontroll används på tre ställen.
function kravPaLogin()
{
    if (empty($_SESSION['auth'])) {
        Res::redirect_error('/login', 'Logga in först');
        exit;
    }
}

// Visa inlägg.
App::get('/', 'views/home');

// Registrera konto.
App::get('/register', 'views/register');

App::post('/register', function () {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        Res::redirect_error('/register', 'Fel e-postadress');
        return;
    }

    if (strlen($password) < 8) {
        Res::redirect_error('/register', 'Lösenordet måste ha minst 8 tecken');
        return;
    }

    $users = json_decode(file_get_contents('users.json'), true);

    foreach ($users as $user) {
        if ($user['email'] == $email) {
            Res::redirect_error('/register', 'Användaren finns redan');
            return;
        }
    }

    $users[] = [
        'id' => uniqid(),
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT)
    ];

    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
    Res::redirect('/login', 'Registreringen lyckades');
});

// Logga in.
App::get('/login', 'views/login');

App::post('/login', function () {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $users = json_decode(file_get_contents('users.json'), true);

    foreach ($users as $user) {
        if ($user['email'] == $email && password_verify($password, $user['password'])) {
            $_SESSION['auth'] = true;
            $_SESSION['uid'] = $user['id'];
            $_SESSION['email'] = $user['email'];

            Res::redirect('/', 'Du är inloggad');
            return;
        }
    }

    Res::redirect_error('/login', 'Fel e-post eller lösenord');
});

// Logga ut.
App::get('/logout', function () {
    session_destroy();
    Res::redirect('/', 'Du är utloggad');
});

// Visa formuläret för ett nytt inlägg.
App::get('/posts/create', function () {
    kravPaLogin();
    include('views/createPost.php');
});

// Skapa ett inlägg.
App::post('/posts', function () {
    kravPaLogin();

    $title = trim($_POST['title'] ?? '');
    $text = trim($_POST['text'] ?? '');

    if (empty($title) || empty($text)) {
        Res::redirect_error('/posts/create', 'Fyll i titel och text');
        return;
    }

    $image = '';

    // Bilden är frivillig.
    if (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['error'] != UPLOAD_ERR_OK || $_FILES['image']['size'] > 10485760) {
            Res::redirect_error('/posts/create', 'Bilden får vara högst 10 MB');
            return;
        }

        $info = getimagesize($_FILES['image']['tmp_name']);
        $formats = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!$info || empty($formats[$info['mime']])) {
            Res::redirect_error('/posts/create', 'Välj JPG, PNG eller WebP');
            return;
        }

        $name = uniqid() . '.' . $formats[$info['mime']];

        if (!move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $name)) {
            Res::redirect_error('/posts/create', 'Bilden kunde inte sparas');
            return;
        }

        $image = '/uploads/' . $name;
    }

    Posts::create($title, $text, $_SESSION['uid'], $image);
    Res::redirect('/', 'Inlägget har sparats');
});

// Ta bort ett eget inlägg.
App::post('/posts/delete/$id', function ($id) {
    kravPaLogin();

    if (Posts::delete($id, $_SESSION['uid'])) {
        Res::redirect('/', 'Inlägget är borttaget');
        return;
    }

    Res::redirect_error('/', 'Kunde inte ta bort inlägget');
});

App::any('/404', 'views/404');
