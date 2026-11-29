<?php

// VAD: Låt PHP:s lokala testserver visa sparade bildfiler.
// VARFÖR: Annars skickas även bildadressen till vår router.
// HUR: return false gör att testservern hämtar filen direkt.
// Detta gäller bara bilder i uploads när vi använder php -S ... index.php.
if (PHP_SAPI === 'cli-server' &&
    strpos($_SERVER['REQUEST_URI'], '/uploads/') === 0) {
    return false;
}

// VAD: Skapa användarfilen om den inte finns.
// VARFÖR: Alla börjar utan registrerade konton och konton ska inte delas på GitHub.
// HUR: file_exists kontrollerar filen och file_put_contents skriver en tom lista.
if (!file_exists(__DIR__ . '/users.json')) {
    file_put_contents(__DIR__ . '/users.json', '[]');
}

// VAD: Skapa en tom inläggslista om den saknas.
// VARFÖR: Bilder och inlägg är lokalt innehåll, inte offentlig GitHub-kod.
// HUR: Samma file_exists och file_put_contents som för användarlistan.
if (!file_exists(__DIR__ . '/posts.json')) {
    file_put_contents(__DIR__ . '/posts.json', '[]');
}


// VAD: En session gör att PHP kan komma ihåg användaren.
// VARFÖR: Man måste vara inloggad för att skapa och ta bort inlägg.
// HUR: Jag startar sessionen innan någon HTML visas.
session_start([
    'cookie_httponly' => true
]);


// VAD: require_once läser in andra PHP-filer en gång.
// VARFÖR: Routern, svaren och JSON-funktionerna finns i egna filer.
// HUR: Jag använder samma uppdelning som i lärarens GitHub.
require_once('router.php');
require_once('response.php');
require_once('postsModel.php');


// ============================================================
// STARTSIDAN - READ
// ============================================================

// VAD: GET / öppnar startsidan.
// VARFÖR: Alla besökare ska kunna se de sparade inläggen.
// HUR: Routern öppnar views/home.php.
App::get('/', 'views/home');


// ============================================================
// REGISTRERA EN ANVÄNDARE
// ============================================================

// VAD: Visa formuläret för registrering.
// VARFÖR: Användaren behöver ett konto för att kunna logga in.
// HUR: GET visar HTML-filen, men sparar inga uppgifter.
App::get('/register', 'views/register');


// VAD: POST tar emot uppgifter från registreringsformuläret.
// VARFÖR: PHP ska kontrollera och spara en ny användare.
// HUR: Formuläret skickar email och password med method="post".
App::post('/register', function () {

    // VAD: Hämta de två värdena som användaren skrev.
    // VARFÖR: Vi behöver e-post och lösenord för registreringen.
    // HUR: name="email" och name="password" finns i formuläret.
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // VAD: Kontrollera att e-posten är giltig och lösenordet långt nog.
    // VARFÖR: Tomma eller felaktiga uppgifter ska inte sparas.
    // HUR: filter_var och strlen används också i lärarens exempel.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        Res::redirect_error('/register', 'Kontrollera uppgifterna');
        return;
    }

    // VAD: Läs användarna från vår JSON-fil.
    // VARFÖR: Vi måste kontrollera om e-postadressen redan finns.
    // HUR: file_get_contents läser och json_decode gör en PHP-array.
    $users = json_decode(file_get_contents('users.json'), true);

    if (!is_array($users)) {
        $users = [];
    }

    // VAD: Gå igenom användarna en i taget.
    // VARFÖR: Samma e-postadress ska inte registreras två gånger.
    // HUR: foreach läser varje användare i listan.
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            Res::redirect_error('/register', 'Användaren finns redan');
            return;
        }
    }

    // VAD: Lägg till den nya användaren i arrayen.
    // VARFÖR: Kontot ska finnas kvar när sidan laddas om.
    // HUR: uniqid skapar id och password_hash skyddar lösenordet.
    $users[] = [
        'id' => uniqid(),
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT)
    ];

    // VAD: Gör om PHP-arrayen till JSON och spara den.
    // VARFÖR: users.json är projektets enkla datalagring.
    // HUR: json_encode gör text och file_put_contents skriver filen.
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));

    Res::redirect('/login', 'Registreringen lyckades');
});


// ============================================================
// LOGGA IN OCH LOGGA UT
// ============================================================

// VAD: GET /login visar formuläret för inloggning.
// VARFÖR: Användaren behöver skriva sin e-post och sitt lösenord.
// HUR: Routern öppnar views/login.php.
App::get('/login', 'views/login');


// VAD: POST /login kontrollerar användarens uppgifter.
// VARFÖR: Bara rätt lösenord ska ge en inloggad session.
// HUR: Vi jämför formulärdata med användarna i users.json.
App::post('/login', function () {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $users = json_decode(file_get_contents('users.json'), true);

    if (!is_array($users)) {
        $users = [];
    }

    // VAD: Leta efter användaren och kontrollera lösenordet.
    // VARFÖR: password_verify jämför med det hashade lösenordet.
    // HUR: Om båda stämmer sparar vi användarens id i sessionen.
    foreach ($users as $user) {
        if ($user['email'] === $email && password_verify($password, $user['password'])) {

            $_SESSION['auth'] = true;
            $_SESSION['uid'] = $user['id'];
            $_SESSION['email'] = $user['email'];

            Res::redirect('/', 'Du ar inloggad');
            return;
        }
    }

    // VAD: Visa ett enkelt fel när inloggningen misslyckas.
    // VARFÖR: Användaren ska få försöka igen.
    // HUR: redirect_error skickar tillbaka oss till inloggningssidan.
    Res::redirect_error('/login', 'Fel e-post eller losenord');
});


// VAD: Logga ut användaren.
// VARFÖR: Inloggningen ska inte fortsätta efter utloggning.
// HUR: session_destroy avslutar sessionen på servern.
App::get('/logout', function () {
    session_destroy();
    Res::redirect('/', 'Du ar utloggad');
});


// ============================================================
// SKAPA ETT INLÄGG - CREATE
// ============================================================

// VAD: Visa formuläret för ett nytt inlägg.
// VARFÖR: Enbart inloggade får skapa inlägg enligt E-kraven.
// HUR: Vi kontrollerar sessionen innan formuläret öppnas.
App::get('/posts/create', function () {

    if (empty($_SESSION['auth'])) {
        Res::redirect_error('/login', 'Logga in forst');
        return;
    }

    require('views/createPost.php');
});


// VAD: Ta emot ett nytt inlägg från formuläret.
// VARFÖR: Titeln och texten ska sparas i posts.json.
// HUR: Vi använder POST, kontrollerar sessionen och anropar modellen.
App::post('/posts', function () {

    if (empty($_SESSION['auth'])) {
        Res::redirect_error('/login', 'Logga in forst');
        return;
    }

    // VAD: Läs rubrik och text från formuläret.
    // VARFÖR: Vi behöver veta vad som ska sparas.
    // HUR: trim tar bort onödiga mellanslag i början och slutet.
    $title = trim($_POST['title'] ?? '');
    $text = trim($_POST['text'] ?? '');

    // VAD: Kontrollera att båda fälten är ifyllda.
    // VARFÖR: Tomma inlägg ska inte sparas.
    // HUR: Om ett värde är tomt skickas användaren till formuläret igen.
    if ($title === '' || $text === '') {
        Res::redirect_error('/posts/create', 'Fyll i bada falten');
        return;
    }

    // VAD: Börja utan bild.
    // VARFÖR: Det ska gå att skapa inlägg även utan att välja en fil.
    // HUR: Vi fyller i bildadressen bara om en fil har valts.
    $image = '';

    // VAD: Kontrollera om användaren har valt en fil från datorn.
    // VARFÖR: Bilden är frivillig.
    // HUR: $_FILES innehåller filer som skickas från formuläret.
    if (isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

        // VAD: Kontrollera att uppladdningen fungerade.
        // VARFÖR: Felaktiga uppladdningar får inte sparas.
        // HUR: UPLOAD_ERR_OK betyder att PHP tog emot filen.
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            Res::redirect_error('/posts/create', 'Uppladdningen misslyckades. Prova JPG PNG eller WebP under 10 MB');
            return;
        }

        // VAD: Tillåt bilder på högst 10 MB.
        // VARFÖR: Vanliga mobilbilder kan vara större än 2 MB.
        // HUR: size är filstorleken i byte.
        if ($_FILES['image']['size'] > 10 * 1024 * 1024) {
            Res::redirect_error('/posts/create', 'Bilden ar for stor. Valj en bild pa hogst 10 MB');
            return;
        }

        // VAD: Undersök innehållet i filen.
        // VARFÖR: En fil kan ha fel namn eller vara något annat än en bild.
        // HUR: getimagesize läser bildinformationen från tillfälliga filen.
        $info = getimagesize($_FILES['image']['tmp_name']);

        if ($info === false) {
            Res::redirect_error('/posts/create', 'Valj en riktig bildfil');
            return;
        }

        // VAD: Välj filändelse utifrån bildens verkliga typ.
        // VARFÖR: Vi ska bara acceptera JPG, PNG och WebP.
        // HUR: mime kommer från getimagesize, inte från filens namn.
        if ($info['mime'] === 'image/jpeg') {
            $extension = 'jpg';
        } elseif ($info['mime'] === 'image/png') {
            $extension = 'png';
        } elseif ($info['mime'] === 'image/webp') {
            $extension = 'webp';
        } else {
            Res::redirect_error('/posts/create', 'Valj JPG, PNG eller WebP');
            return;
        }

        // VAD: Ge bilden ett eget namn och en plats i uploads-mappen.
        // VARFÖR: Två bilder med samma originalnamn ska inte skriva över varandra.
        // HUR: uniqid finns redan i projektet och skapar ett id.
        $fileName = uniqid() . '.' . $extension;
        $filePath = __DIR__ . '/uploads/' . $fileName;

        // VAD: Flytta den mottagna bilden till projektets uploads-mapp.
        // VARFÖR: Filen ska finnas kvar efter att formuläret skickats.
        // HUR: move_uploaded_file sparar den uppladdade filen på servern.
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
            Res::redirect_error('/posts/create', 'Kunde inte spara bilden');
            return;
        }

        // VAD: Spara bildens sökväg som text i posts.json.
        // VARFÖR: Startsidan behöver kunna hitta filen efteråt.
        // HUR: /uploads/ är den mapp där bilden just sparades.
        $image = '/uploads/' . $fileName;
    }

    // VAD: Spara inlägget med titel, text och frivillig bildfil.
    // VARFÖR: Inlägget ska finnas kvar när sidan laddas om.
    // HUR: Posts::create sparar informationen i posts.json.
    Posts::create($title, $text, $_SESSION['uid'], $image);

    Res::redirect('/', 'Inlagget har sparats');
});


// ============================================================
// TA BORT ETT INLÄGG - DELETE
// ============================================================

// VAD: Ta bort ett inlägg med ett visst id.
// VARFÖR: E-kraven säger att enbart inloggade får ta bort data.
// HUR: id kommer från adressen /posts/delete/$id.
//      POST används så att en vanlig länk inte raderar något.
App::post('/posts/delete/$id', function ($id) {

    if (empty($_SESSION['auth'])) {
        Res::redirect_error('/login', 'Logga in forst');
        return;
    }

    // VAD: Leta upp och ta bort inlägget ur JSON-filen.
    // VARFÖR: Bara den som skapat inlägget får ta bort det.
    // HUR: Vi skickar med både inläggets id och användarens id.
    $deleted = Posts::delete($id, $_SESSION['uid']);

    if (!$deleted) {
        Res::redirect_error('/', 'Kunde inte ta bort inlagget');
        return;
    }

    Res::redirect('/', 'Inlagget ar borttaget');
});


// VAD: Visa en 404-sida för okända adresser.
// VARFÖR: Användaren ska få svar även om sidan inte finns.
// HUR: App::any är en funktion i lärarens router.php.
App::any('/404', 'views/404');
