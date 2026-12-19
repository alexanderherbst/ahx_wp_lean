# AHX WP Lean

Kleines, responsives WordPress-Theme mit Fokus auf Einfachheit, Zugänglichkeit und leichter Anpassbarkeit.

## Features
- Responsive Layout mit zweistufiger Navigation
- Accessibility-Verbesserungen (Skip-Link, ARIA für Burger-Button)
- `wp_nav_menu()`-Support mit Fallback auf Seitenstruktur (depth=2)
- Enqueue-Optimierungen (Cache-Busting via `filemtime`, Skript im Footer)
- Automatisch angelegtes Default-Menu beim Theme-Aktivieren
- Benutzerbezogener heller/dunkler Farbmodus mit automatischer Systemeinstellung
- Pro Seite wählbare volle Inhaltsbreite oder die bestehende zentrierte Darstellung

## Seitenbreite
Im Seiteneditor unter **Seite → Template** das Template **Volle Breite**
auswählen und die Seite aktualisieren. Das Standard-Template behält die bisherige
zentrierte Breite und die eingestellten Modulränder bei. Bei voller Breite entfallen
die seitliche Begrenzung und die seitlichen Standardränder der direkten
Inhaltselemente. Wie beim Footer bleiben links und rechts 20 Pixel Abstand zum
Seitenrand; vertikale Abstände bleiben erhalten. Kopf- und Fußbereich sowie
die Darstellung von Beiträgen und anderen Seiten sind davon nicht betroffen.
Einzelne Plugins oder Inhaltselemente können weiterhin eigene Breiten oder
Innenabstände vorgeben.

## Farbmodus
Unter **Profil bearbeiten → Frontend-Darstellung → Farbmodus** kann jeder
angemeldete Benutzer **Automatisch (Systemeinstellung)**, **Hell** oder
**Dunkel** auswählen und mit dem Profil speichern. Die Einstellung gilt für
das Frontend, nicht für die WordPress-Verwaltung. Gäste und Profile ohne
gespeicherte Auswahl folgen der Systemeinstellung. Im automatischen Modus
werden Änderungen der Systemeinstellung auch auf einer geöffneten Seite
übernommen.

Die Auswahl wird als Benutzermetadatum `ahx_lean_color_mode` gespeichert.
Das HTML-Element erhält `data-ahx-color-mode`; gemeinsame CSS-Variablen
`--ahx-color-*` steuern Seitenhintergrund, Schrift, Navigation, Formulare und
Theme-Flächen. AHX WP Media übernimmt diese Farben für Galerie, Filterdialog
und Einzelansicht. Andere Plugins mit fest vorgegebenen Farben müssen diese
Variablen selbst verwenden. Seitencaches müssen angemeldete Benutzer
ausnehmen, damit keine fremde Profilansicht ausgeliefert wird.

Profiltests ohne Änderungen an vorhandenen Benutzerdaten:

```powershell
$env:AHX_WORDPRESS_LOAD = 'C:\path\to\wordpress\wp-load.php'
php -d xdebug.mode=off .\tests\color-mode.php
```

## Installation
1. Ordner `ahx_wp_lean` in `wp-content/themes/` kopieren.
2. Theme im WP-Admin unter Design → Themes aktivieren.
3. Im Admin unter Design → Menüs ein Menü anlegen oder das automatisch erstellte Menü anpassen.

## Anpassung / Entwicklung
- Hauptdateien:
  - [functions.php](functions.php) — Theme-Supports, Enqueue, Aktivierungs-Routinen
  - [header.php](header.php) — Seitenkopf, Skip-Link, Navigation
  - [template-parts/navigation.php](template-parts/navigation.php) — `wp_nav_menu()`-Einbindung
  - [style.css](style.css) — Basis-Styles
  - [script.js](script.js) — Menü-Toggle / Accessibility

- Übersetzungen: `load_theme_textdomain()` ist vorhanden; PO/POT-Dateien legen Sie in `languages/` ab.
- Für Produktionsbetrieb: CSS/JS minifizieren und Bilder optimieren (WebP, srcset).
- Das Beitragsbild erscheint auf statischen Seiten (`page.php`) als vollbreite Grafik. Die Höhe lässt sich über `--post-featured-image-height` in `style.css` festlegen (Standard: `320px`); das Bild wird bei Bedarf mittig zugeschnitten. Ist der Seitentitel sichtbar, liegt er in einer zum Farbmodus passenden transluzenten Box am unteren Bildrand.
- Bild- und Headerhöhe können im Customizer unter **Design → Customizer → Layout** eingestellt werden (Beitragsbild: 100–1200 Pixel, Header: 40–300 Pixel).

## To‑Do / Empfehlungen
- Ergänzen von Templates: `single.php`, `page.php`, `404.php`, `archive.php`
- Erweiterte Accessibility: Keyboard-Navigation für Untermenüs
- Bildoptimierung und responsive `srcset`
- Optional: `theme.json` für Block-Editor-Support

## License
Dieses Theme steht unter der GNU General Public License v2 (oder später).

---
Wenn du möchtest, erstelle ich eine POT-Datei, ergänze fehlende Templates oder richte eine kleine Build-Pipeline ein.
