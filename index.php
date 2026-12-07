<?php

// Starta sessionen och ladda lärarens filer.
session_start(['cookie_httponly' => true]);

require_once('router.php');
require_once('response.php');
require_once('postsModel.php');

// Skapa tomma JSON-filer första gången projektet startas.
if (!file_exists('users.json')) {
    file_put_contents('users.json', '[]');
}

if (!file_exists('posts.json')) {
    file_put_contents('posts.json', '[]');
}

// READ - visa alla inlägg.
App::get('/', 'views/home');

// REGISTER - visa formuläret.
App::get('/register', 'views/register');

// REGISTER - spara en användare.
App::post('/register', function () {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Samma kontroller som i lärarens kod.
    if (empty($email) || empty($password)) {
        Res::redirect_error('/register', 'Fyll i e-post och lösenord');
        return;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        Res::redirect_error('/register', 'Fel e-postadress');
        return;
    }

    if (strlen($password) < 8) {
        Res::redirect_error('/register', 'Minst 8 tecken i lösenordet');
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

// LOGIN - visa formuläret.
App::get('/login', 'views/login');

// LOGIN - kontrollera e-post och lösenord.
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

// LOGOUT.
App::get('/logout', function () {
    session_destroy();
    Res::redirect('/', 'Du är utloggad');
});

// CREATE - visa formuläret (endast inloggade).
App::get('/posts/create', function () {
    if (empty($_SESSION['auth'])) {
        Res::redirect_error('/login', 'Logga in först');
        return;
    }

    include('views/createPost.php');
});

// CREATE - spara ett inlägg (endast inloggade).
App::post('/posts', function () {
    if (empty($_SESSION['auth'])) {
        Res::redirect_error('/login', 'Logga in först');
        return;
    }

    $title = trim($_POST['title'] ?? '');
    $text = trim($_POST['text'] ?? '');

    if (empty($title) || empty($text)) {
        Res::redirect_error('/posts/create', 'Fyll i titel och text');
        return;
    }

    $image = '';

    // Bilden är frivillig. Utan vald bild sparas bara texten.
    if (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['error'] != UPLOAD_ERR_OK || $_FILES['image']['size'] > 10485760) {
            Res::redirect_error('/posts/create', 'Bilden får vara högst 10 MB');
            return;
        }

        $info = getimagesize($_FILES['image']['tmp_name']);

        if ($info === false) {
            Res::redirect_error('/posts/create', 'Välj en riktig bild');
            return;
        }

        // Godkänn bara JPG, PNG och WebP.
        if ($info['mime'] == 'image/jpeg') {
            $extension = 'jpg';
        } elseif ($info['mime'] == 'image/png') {
            $extension = 'png';
        } elseif ($info['mime'] == 'image/webp') {
            $extension = 'webp';
        } else {
            Res::redirect_error('/posts/create', 'Välj JPG, PNG eller WebP');
            return;
        }

        $name = uniqid() . '.' . $extension;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $name)) {
            Res::redirect_error('/posts/create', 'Bilden kunde inte sparas');
            return;
        }

        $image = '/uploads/' . $name;
    }

    Posts::create($title, $text, $_SESSION['uid'], $image);
    Res::redirect('/', 'Inlägget har sparats');
});

// DELETE - bara den som skapade inlägget får ta bort det.
App::post('/posts/delete/$id', function ($id) {
    if (empty($_SESSION['auth'])) {
        Res::redirect_error('/login', 'Logga in först');
        return;
    }

    if (Posts::delete($id, $_SESSION['uid'])) {
        Res::redirect('/', 'Inlägget är borttaget');
        return;
    }

    Res::redirect_error('/', 'Kunde inte ta bort inlägget');
});

// Okänd adress.
App::any('/404', 'views/404');
