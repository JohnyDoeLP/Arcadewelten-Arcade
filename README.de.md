# Arcadewelten Arcade für phpBB 3.3

**Veröffentlicht – mit 1.0.0 endet die Beta. Wie bei jeder Erweiterung gilt: erst an einer Kopie des Forums ausprobieren, dann auf das laufende. Aktuelle Version: siehe [neuestes Release](https://github.com/JohnyDoeLP/Arcadewelten-Arcade/releases/latest).**

Selbst gehostete Spielhalle für phpBB 3.3: Spieleliste mit Kategorien, Bestenlisten, Turniere, Duelle und Ruhmeshalle.
Keine Verbindungen nach außen, keine Werbung, kein Lizenzserver, keine Spiel-Limits. Open Source unter der GPL-2.0.

Schritt-für-Schritt-Anleitung: siehe `INSTALL.de.md`.

## Unabhängig und datenschutzfreundlich

- **Alles auf deinem Server:** Spielhalle, Spiele und der Flash-Emulator Ruffle werden ausschließlich von deinem eigenen Server geladen. Es gibt keinen Lizenzserver und keine Verbindung zu einem Dienst des Herstellers.
- Optionaler Spielhallen-Block auf der Foren-Übersicht: neue Spiele, Kategorien und Turnier-Hinweis
- Eigene `sitemap.xml` für Suchmaschinen: Startseite, Kategorien und Gast-Spiele
- Benachrichtigung, wenn jemand deinen Rekord überbietet (abschaltbar)
- Kategorien mit Zeitraum: nur zu Weihnachten, Ostern oder Halloween sichtbar
- Statistik-Seite pro Mitglied: Runden, Medaillen, beste Platzierungen, Duelle und Turniere
- **Läuft auch mit Werbeblockern und DNS-Filtern** (z. B. Pi-hole oder die Sperrliste der Fritzbox), weil es nichts gibt, was blockiert werden könnte. Selbst in einem Netz ohne Zugang zu fremden Servern funktioniert alles.
- **Keine Werbung, kein Tracking:** Die Erweiterung selbst bindet nichts davon ein, beim Spielen gehen keine Daten an Dritte. Ob du in deinem Forum Werbung schaltest, bleibt deine Entscheidung. Der passende Abschnitt für die Datenschutzerklärung wird automatisch erzeugt.
- **Kein Abo, keine Limits, Open Source:** Die Spielhalle gehört dir. Auch wenn das Projekt eines Tages eingestellt würde, läuft sie weiter.

## Funktionen

- Rechte über phpBB: Benutzerrecht „Kann die Spielhalle benutzen“, Kategorien nur für bestimmte Benutzergruppen sichtbar (z. B. Ü18)
- Spieleliste mit Kategorie-Kacheln (Bild, Spielanzahl, Kategorie-Champion), Suche und Seitenaufteilung; optional Passwort pro Kategorie; 22 mitgelieferte Kategorie-Bilder (auch Ostern und Weihnachten), eigene Bilder einfach in `images/arcade/cats/` ablegen
- „Wer ist online?“ zeigt, wer in der Spielhalle ist und was gerade gespielt wird – ohne Spielnamen aus Kategorien mit Passwort, aus Gruppen-Kategorien (für alle ohne Zugriff) und aus Kategorien, in denen du es abschaltest
- Kino-Modus („Licht aus“), Handy-/Touch-Spiele mit Vollbild-Start (auch auf dem iPhone), Leiste „Zuletzt gespielt“
- Favoriten (Herz), Medaillen 🥇🥈🥉 neben Beiträgen, „Spiel melden“ mit Liste im ACP, Massenbearbeitung von Mindestzeit, Höchstpunktzahl und Punkten
- Foren-Anbindung (ArcadeBot): neue Spiele und Saison-Top-10 automatisch als Forenbeiträge, Spielthema als Diskussionsthema, eigenes News-Forum pro Kategorie
- Untermenü „Spielhalle“ im Kopfbereich mit Turnieren, Duellen und „Zufälliges Spiel“ (abschaltbar)
- Jackpot (mit Ultimate Points, abschaltbar): ein Teil der Spielkosten wandert in einen Topf pro Spiel, wer den Allzeit-Rekord knackt, gewinnt ihn – einstellbar global, pro Kategorie und pro Spiel
- Schutz vor Schummeln: Mindestspielzeit, Höchstpunktzahl und Ausreißer-Erkennung mit Prüfliste im ACP
- Warnung vor Spielen, die Inhalte fremder Server laden (lokale Prüfung), mit optionalem Hinweis an die Spieler vor dem Start
- Strenger Modus (standardmäßig aus): der Browser darf Spieldateien nur vom eigenen Server laden, damit auch das draußen bleibt, was ein Spiel erst beim Spielen nachladen will
- Turniere: mehrere Spiele über einen Zeitraum, Gesamtwertung nach Turnierpunkten, Countdown, optionale Prämien (Ultimate Points) und Beiträge des ArcadeBots zu Start und Ende
- Urkunden für die ersten drei Plätze am Ende einer Saison und eines Turniers: als Bild unter dem Ergebnis im Forum und auf der Statistikseite zum Herunterladen, in drei wählbaren Gestaltungen
- Duelle: Mitglieder fordern sich mit ihrem Rekord heraus, mit phpBB-Benachrichtigungen; „Neu“-Schild für frisch installierte Spiele
- Spiele bewerten: 1–5 Sterne pro Mitglied und Spiel (nur nach dem Spielen, änderbar), Durchschnitt in der Spieleliste; Spieleliste sortierbar nach Name, Bewertung, Beliebtheit und Neuheit
- Bestenliste pro Spiel mit Pokalen für Platz 1–3, Ruhmeshalle (Siegertreppchen mit Avataren)
- Rekorde im Forum: neben Beiträgen, im Profil, neueste Rekorde auf der Foren-Übersicht und auf der Spielhallen-Seite
- Die laufende Saison auf der Spielhallen-Seite: seit wann sie läuft und, wenn ein Ende gesetzt ist, wie viele Tage noch bleiben
- Hilfeseite zur Spielhalle in der Hilfe von phpBB (`app.php/help/arcade`), über 40 Fragen auf Deutsch und Englisch, auch für Gäste lesbar; Abschnitte zu abgeschalteten Teilen werden weggelassen. Abschaltbar
- Spiel als ZIP herausgeben (standardmäßig aus): an ein Recht gebunden, und jedes Spiel muss einzeln dafür freigegeben werden. Die Spieleliste zählt, wie oft ein Spiel geholt wurde, und kann den Zähler zurücksetzen
- Gäste sehen nur Spiele, die du für sie freigibst; keine Bestenlisten und keine geschützten Kategorien für Gäste
- Flash-Spiele über [Ruffle](https://ruffle.rs) (selbst gehostet, kein CDN)
- Passt sich hellen und dunklen Styles an (auf prosilver basierend): Rahmen und Kacheln übernehmen die Farben des Styles; Style-Autoren können die Farben über CSS-Variablen (`--aw-…` in `arcade.css`) anpassen
- Import vorhandener Spiele aus einem Spiele-Ordner (Installationsdateien werden gelesen, nie ausgeführt); die Punkte-Schnittstelle wird aus der Spieldatei selbst erkannt. Auch Installationsdateien von SMF Arcade werden verstanden
- Spiel als ZIP im ACP hochladen, für Foren ohne FTP-Zugang; entpackt werden nur unbedenkliche Dateitypen. Ein bereits installiertes Spiel lässt sich damit auch aktualisieren, ohne seine Bestenliste zu verlieren
- Ein aktualisiertes Spiel kommt vollständig an: die Spielhalle schreibt eine Versionsmarkierung in die Adressen der Dateien, die ein Spiel selbst nachlädt – ein Browser mit den alten Kopien holt sich die neuen, statt eine Mischung auszuliefern. Ein per FTP getauschtes Spiel wird am Datum seiner Hauptdatei erkannt
- Schutz der Installationsdateien: ein Knopf schreibt eine `.htaccess` in den Spiele-Ordner, damit Installationsdateien nicht über die Adresszeile aufgerufen werden können (nur Apache)
- Optional: Anbindung an [Ultimate Points](https://github.com/dmzx/Ultimate-Points-Extension) – Kosten pro Spiel, Belohnung pro Runde, Saisonprämien für Platz 1–3, monatlicher Saisonabschluss mit Vorschau
- Plausibilitätsprüfung gegen manipulierte Punkte: Mindestspielzeit und Höchstpunktzahl; verdächtige Ergebnisse landen in einer Prüfliste im ACP
- ACP: Einstellungen, Spiele, Spiele hinzufügen, Kategorien, Prüfliste, Saisonabschluss, Spielezähler zurücksetzen, Diagnose-Protokoll
- DSGVO-freundlich: gespeichert werden je Mitglied und Spiel nur beste Punktzahl, Zeitpunkt und Anzahl der Versuche; Daten gelöschter Mitglieder werden mitgelöscht; passender Abschnitt in der Datenschutzerklärung des Forums wird automatisch ergänzt

## Unterstützte Punkte-Schnittstellen

| Spieltyp | Schnittstelle |
| --- | --- |
| Flash | IBPro (`index.php?act=Arcade&do=newscore`) |
| Flash | IBPro v3 / v32 (`index.php?autocom=arcade&do=…`) |
| Flash | Activity Mod (`newscore.php`) – dafür `contrib/root/newscore.php` in den Forum-Root kopieren |
| HTML5 | eigene Schnittstelle: das Spiel ruft `parent.awArcade.submitScore(punkte)` auf |

Nicht unterstützt: ein Flash-Spiel, dessen Spieldatei die eigene Schnittstelle des JV-Arcade-Servers aufruft. Der Import weist es ab und nennt das als Grund. HTML5-Pakete anderer Spielhallen – auch die, die ihre Spieldatei mit Pfad angeben, so wie JV Arcade sie schreibt – werden gelesen und übernommen; ob ein solches Spiel Punkte speichert, hängt an der Schnittstelle, über die es meldet, und beantwortet werden die vier oben genannten.

## Voraussetzungen

- phpBB 3.3.x (getestet bis 3.3.20)
- PHP 8.2 oder neuer (im Betrieb auf 8.5)
- jede Datenbank, die phpBB unterstützt – alle Abfragen baut phpBB selbst. Getestet mit MySQL/MariaDB und SQLite
- optional: Erweiterung Ultimate Points (dmzx)

## Installation

Kurzfassung (ausführlich mit Ordner-Übersicht in `INSTALL.de.md`):

1. Den Ordner `arcadewelten` nach `ext/` im Forum hochladen → `ext/arcadewelten/arcade/`.
2. Spiele nach `arcade/games/<name>/` im Forum-Root legen (je Spiel: `<name>.php`, `<name>.swf`, Bild).
   IBPro-v3-Spiele brauchen zusätzlich ihre Daten unter `arcade/gamedata/<name>/`.
3. ACP → Anpassen → Erweiterungen verwalten → „Arcadewelten Arcade“ aktivieren.
4. ACP → Erweiterungen → Spielhalle → Spiele hinzufügen → „Spiele aus dem Spiele-Ordner übernehmen“.
5. Nur für Activity-Mod-Spiele: `contrib/root/newscore.php` in den Forum-Root kopieren.

Die Spielhalle erreichst du unter `app.php/arcadehall` (mit URL-Rewriting unter `/arcadehall`) und über den Link „Spielhalle“ im Menü.

## Umstieg von JV phpBB Arcade

1. Datenbank sichern.
2. Im ACP „phpBB Arcade“ und „JVA Core“ deaktivieren und „Arbeitsdaten löschen“ wählen.
3. `ext/jv/` löschen. Im Ordner `arcade/` nur `games/` und `gamedata/` behalten.
4. Diese Erweiterung installieren und die Spiele importieren.
5. Optional: `contrib/root/arcade.php` in den Forum-Root kopieren (neben die `index.php`). Alte Links aus Beiträgen wie `arcade.php?mode=stats&u=2` führen dann zur Rekordseite des Mitglieds, andere alte Spielhallen-Links zur Spielhalle. Nur nötig, wenn noch viele alte Beiträge solche Links enthalten.

## HTML5-Spiele

Ein HTML5-Spiel liegt in `arcade/games/<name>/` mit `index.html`, einer Installationsdatei `<name>.php` mit `'game_type' => GAME_TYPE_HTML5` und einem Bild.
Bei Game Over ruft es auf:

```javascript
parent.awArcade.submitScore(endpunktzahl);
```

Spielsitzung und Formular-Token erledigt die Spielseite der Spielhalle.

## Geplant

Was als Nächstes kommt, steht in `ROADMAP.md`.

## Datenschutz

Die Spielhalle hängt an die Datenschutzerklärung des Forums (`ucp.php?mode=privacy`) automatisch einen Abschnitt „Spielhalle“ an. Der Text passt sich den Einstellungen an (Gäste, Plausibilitätsprüfung, Kategorie-Passwörter, Punkte, Diagnose) und lässt sich im ACP abschalten. Wer eine eigene Datenschutzerklärung pflegt, findet einen Textbaustein in `contrib/privacy.de.txt`.

## Bekannte Einschränkungen

- Flash-Spiele laufen über den Emulator Ruffle. Ältere Spiele (ActionScript 1/2, also praktisch alle klassischen Arcade-Spiele) laufen sehr gut. ActionScript 3 unterstützt Ruffle inzwischen weitgehend, aber noch nicht vollständig; AS3-Spiele mit eigener Punkte-Übertragung (z. B. für phpBB Arcade) speichern bei uns keine Punkte.
- Punkte aus Browser-Spielen lassen sich nie vollständig gegen Manipulation absichern. Die Spielhalle prüft Spielsitzungen, die IBPro-v3-Prüfsumme, eine Mindestspielzeit und optional eine Höchstpunktzahl pro Spiel.
- **Auf einem Forum mit SQLite bricht „Arbeitsdaten löschen" ab** – mit einem Syntaxfehler bei `2`, und zwar mittendrin: ein Teil der Migrationen ist dann schon zurückgerollt, der Rest nicht, und ein zweiter Versuch kommt nicht weiter. Das ist phpBB selbst: Beim Entfernen einer Spalte schneidet es die Anweisung am nächsten Komma ab, und eine `DECIMAL(20,2)`-Spalte – eine Punktzahl, eine Prämie, ein Jackpot – trägt eines in ihrem Typ. Betroffen ist jede Erweiterung mit einer solchen Spalte. **Auf SQLite also nicht „Arbeitsdaten löschen" wählen, sondern deaktivieren und den Ordner löschen** – das Forum läuft danach normal weiter. Wer alles loswerden will, entfernt von Hand die Tabellen `*_aw_arcade_*`, die Einstellungen `aw_arcade_%` und die Migrationszeilen der Erweiterung. Foren auf MySQL/MariaDB trifft es nicht.
- Spiele, die ihre Punkte aus einer ActionScript-Funktion heraus senden, speichern unter Ruffle ohne Patch keine Punkte. Solche Spiele mit `contrib/tools/ruffle_function_geturl_patch.py` patchen (Python 3, Original vorher sichern). Der Diagnose-Schalter im ACP zeigt bei betroffenen Spielen `super=…` / `arguments=`.

## Kategorie-Bilder

Die 22 Bilder in `ext/arcadewelten/arcade/images/cats/` wurden für Arcadewelten mit KI-Unterstützung (ChatGPT) erstellt und stehen unter **CC0** – sie dürfen ohne Einschränkung genutzt, verändert und weitergegeben werden, auch unabhängig von dieser Erweiterung. Sie enthalten keine fremden Figuren oder Marken.

## Hilfe und Support

Fragen zur Installation, Probleme mit Spielen, Fehlermeldungen: Das Support-Forum liegt auf
[arcadewelten.eu](https://arcadewelten.eu/phpBB2/viewforum.php?f=59) — **Hilfe & Fehler** ist die Anlaufstelle für Fragen,
unter **Ankündigungen & Downloads** stehen die Releases, die Spiele-Pakete und die Leitfäden, und in **Wünsche: Spiele & Funktionen** sammelt sich, was in die Roadmap wandert. Gäste dürfen dort ebenfalls schreiben.

Wer lieber auf [GitHub](https://github.com/JohnyDoeLP/Arcadewelten-Arcade/issues) meldet, kann das genauso tun.

## Eigene Spiele einbauen

Wie ein Spiel gepackt sein muss, damit die Spielhalle es annimmt, steht in [PACKAGING.md](PACKAGING.md) – Ordnerstruktur, Installationsdatei für Flash und HTML5, und was nicht ins Archiv gehört.

## Lizenz

GPL-2.0-only, siehe `license.txt`.
Ruffle steht unter MIT / Apache-2.0, siehe `styles/all/theme/ruffle/LICENSE_*`.

© 2026 Patrick Overmann – [arcadewelten.eu](https://arcadewelten.eu)
