# Executieve Functies – PHP demo

## Bestanden
- `index.php` – de pagina, voorbeeldgegevens en navigatie.
- `style.css` – alle vormgeving.
- `script.js` – kleine JavaScript-interactie.
- `fotos/` – afbeeldingen (logo en achtergrond).

## Foto's
- `fotos/deltion_logo.png` – het Deltion-logo linksboven. Klikken op het logo brengt je naar de homepagina (`?pagina=Home`).
- `fotos/militair_achtergrond.png` – de militaire foto op het dashboard. Zet je foto onder deze naam in de map `fotos`.
  Staat er (nog) geen foto, dan toont de website een groen camouflagepatroon.

## Starten
1. Installeer bijvoorbeeld XAMPP.
2. Zet de map `executieve_functies_website` in de map `htdocs`.
3. Start Apache in XAMPP.
4. Open `http://localhost/executieve_functies_website/` in je browser.

PHP is nodig; de website werkt niet volledig wanneer je `index.php` rechtstreeks opent als lokaal HTML-bestand.

## Zelf aanpassen
- Naam, opleiding en meetmomenten: bovenaan `index.php` in `$student`.
- Scores en namen: de array `$functies`.
- Kleuren en afmetingen: `style.css`.

De pagina past op een computerscherm precies in het venster (geen scrollbalk). Op kleine schermen (telefoon) kan wel gescrold worden.
De website gebruikt voorbeeldgegevens en slaat niets op.
