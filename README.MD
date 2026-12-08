# Halvkursprojekt – webbserverprogrammering (E)

En enkel Pinterest-inspirerad CRD-webbplats byggd med PHP, lärarens `router.php` och JSON-filer.
Projektet är inte kopplat till Edubytes.

## Funktioner

- Registrera dig med e-post och lösenord, logga in och logga ut.
- Se alla inlägg utan att logga in.
- Skapa inlägg med titel, text och valfri bild från datorn (JPG, PNG eller WebP, högst 10 MB).
- Ta bort dina egna inlägg när du är inloggad.
- Inläggen sparas i `posts.json`. Bilderna sparas i `uploads/`.

## Starta lokalt

Öppna terminalen i projektmappen och kör:

```bash
php -S localhost:8000 index.php
```

Öppna sedan `http://localhost:8000/register` och skapa ditt konto.

## Användare och GitHub

Filen `users.json` skapas automatiskt med en tom lista (`[]`) vid första starten. Den ignoreras av Git för att e-postadresser och lösenordshashar inte ska laddas upp till det offentliga repositoryt. Det finns därför inga förregistrerade användare i den nya GitHub-versionen.

`posts.json` och bilderna i `uploads/` hålls också utanför GitHub. Båda JSON-filerna skapas automatiskt om de saknas. Därför synkroniseras **källkoden** med GitHub, medan registreringar, inlägg och bilder lagras lokalt i OneDrive-kopian och visas via Herd.

GitHub kör inte PHP-koden. Om samma projekt tidigare kördes på en annan server med en egen `users.json` påverkas inte de kontona av en GitHub-uppdatering.

## Kod

- `index.php` – routes, sessions, registrering, inloggning och uppladdning.
- `router.php` och `response.php` – lärarens hjälpfiler.
- `postsModel.php` – läser och sparar inlägg i JSON.
- `views/` – enkla PHP-sidor med formulär och visning.
- `style.css` – sidans grundläggande utseende.

Koden är förenklad och har korta svenska kommentarer. `session_start();` startar inloggningssessionen. Herds PHP-inställning skyddar sessionskakan med HttpOnly.

## Arbeta med projektet

Webbplatsen öppnas lokalt genom Herd på `http://halvkurs.test`.
Du kan redigera PHP-koden i antingen Herd-mappen eller skolans OneDrive-mapp.
Datorns automatiska synkronisering jämför båda mapparna och skickar kodändringar till GitHub.
Den hämtar också nya kodändringar från GitHub. Detta är inte en publicering av webbplatsen.
Om samma fil ändras på två håll samtidigt sparas båda versionerna för manuell kontroll.


När datorn är avstängd synkroniseras inget. Ändringar hämtas automatiskt nästa gång datorn är igång och du är inloggad.

Synkroniseringen kontrollerar koden ungefär varannan minut. OneDrive används för skolans molnlagring, men själva PHP-webbplatsen körs bara lokalt i Herd.
