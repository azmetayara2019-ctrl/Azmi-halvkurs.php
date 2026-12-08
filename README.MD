# Halvkursprojekt – webbserverprogrammering (E)

En enkel Pinterest-inspirerad CRD-webbplats byggd med PHP och JSON-filer.


## Funktioner

- Registrera dig med e-post och lösenord, logga in och logga ut.
- Se alla inlägg utan att logga in.
- Skapa inlägg med titel, text och valfri bild från datorn 
- Ta bort dina egna inlägg när du är inloggad.
- Inläggen sparas i `posts.json`. Bilderna sparas i `uploads/`.

## Kod

- `index.php` – routes, sessions, registrering, inloggning och uppladdning.
- `router.php` och `response.php` 
- `postsModel.php` – läser och sparar inlägg i JSON.
- `views/` – enkla PHP-sidor med formulär och visning.
- `style.css` – sidans grundläggande utseende.
