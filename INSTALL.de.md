# Installationsanleitung – Arcadewelten Arcade

Diese Anleitung führt dich Schritt für Schritt durch Installation, Spiele-Import und Einrichtung.
Zeitbedarf: etwa 15 Minuten plus Hochladen deiner Spiele.

> **Vorher:** Sichere deine Datenbank (ACP → Wartung → Datensicherung oder phpMyAdmin).
> Wie bei jeder Erweiterung: am besten zuerst an einer Kopie deines Forums ausprobieren.

## 1. Voraussetzungen prüfen

- phpBB **3.3.x** (ACP → Startseite → „Board-Version“), getestet bis **3.3.20**
- PHP **8.2 oder neuer** (ACP → Startseite → „PHP-Version“), im Betrieb auf **8.5**
- FTP-Zugang zu deinem Webspace, für die Erweiterung selbst. Spiele lassen sich danach auch als ZIP im ACP hochladen (Schritt 4)
- optional: Erweiterung **Ultimate Points** (dmzx), wenn Spiele Punkte kosten bzw. bringen sollen

## 2. Erweiterung hochladen

1. ZIP-Datei entpacken. Darin liegt der Ordner `arcadewelten`.
2. Den kompletten Ordner `arcadewelten` per FTP in den Ordner `ext/` deines Forums hochladen.
3. Danach muss es so aussehen:

```
dein-forum/
└── ext/
    └── arcadewelten/
        └── arcade/
            ├── composer.json
            ├── ext.php
            └── …
```

Liegt `composer.json` eine Ebene tiefer (z. B. `ext/arcadewelten/arcade/arcade/`), ist beim Entpacken ein Ordner zu viel entstanden – dann erkennt phpBB die Erweiterung nicht.

## 3. Erweiterung aktivieren

1. ACP → **Anpassen** → **Erweiterungen verwalten**
2. Bei „Arcadewelten Arcade“ auf **Aktivieren** klicken.
3. Im Menü erscheint jetzt der Link **Spielhalle**, im ACP unter **Erweiterungen** der Bereich **Spielhalle**.

## 4. Spiele hochladen

Lege deine Spiele im Forum-Root ab, jedes Spiel in einem eigenen Ordner:

```
dein-forum/
└── arcade/
    ├── games/
    │   └── tetris2/
    │       ├── tetris2.php    ← Installationsdatei
    │       ├── tetris2.swf    ← Spiel
    │       └── tetris2.gif    ← Bild
    └── gamedata/              ← nur für IBPro-v3-Spiele
        └── <spielname>/
```

- Die Installationsdateien im üblichen phpBB-Arcade-Format (`$game_data = array(...)`) werden verstanden, ebenso die von SMF Arcade und JV Arcade.
- IBPro-v3-Spiele brauchen zusätzlich ihren Ordner unter `arcade/gamedata/`.
- Empfohlene Rechte: Ordner **755**, Dateien **644** (777 ist nicht nötig).

**Ohne FTP:** Unter ACP → Erweiterungen → Spielhalle → **Spiele hinzufügen** gibt es ein Upload-Feld für ein einzelnes Spiel als ZIP. Im Archiv liegt der Spiele-Ordner mit seiner Installationsdatei; die Spielhalle entpackt ihn in den Spiele-Ordner und lässt alles weg, was nicht in ein Spiel gehört (siehe `PACKAGING.md`). Lädst du ein Spiel hoch, das es schon gibt, wird es ersetzt und die Bestenliste bleibt erhalten. Für eine große Sammlung ist FTP weiterhin der schnellere Weg.

### Eigene Schrift für die Urkunden (nur bei Bedarf)

Die Urkunden werden mit den Schriften gezeichnet, die die Erweiterung mitbringt. Darin stecken Latein mit allen Akzenten, Griechisch, Kyrillisch und Vietnamesisch – für europäische Foren fehlt nichts.

Schreiben deine Mitglieder in einer Schrift, die dort nicht enthalten ist (Chinesisch, Japanisch, Koreanisch, Thai), lege eine eigene Schriftdatei unter `arcade/fonts/` ab, benannt wie die Datei, die sie ersetzen soll: `serif.ttf`, `serif-bold.ttf`, `serif-italic.ttf`, `sans.ttf`, `sans-bold.ttf`, `sans-light.ttf`. Eine einzelne Datei genügt, der Rest bleibt wie er ist. Der Ordner liegt außerhalb der Erweiterung und überlebt jedes Update.

Arabisch und Hebräisch gehen auch mit eigener Schrift nicht: GD verbindet arabische Buchstaben nicht und dreht die Leserichtung nicht um.

## 5. Spiele importieren

1. ACP → Erweiterungen → Spielhalle → **Kategorien**: Kategorien anlegen (z. B. Action, Puzzle, Klassiker).
2. ACP → Erweiterungen → Spielhalle → **Spiele hinzufügen**: Dort steht die Liste „Spiele aus dem Spiele-Ordner übernehmen“.
3. Gewünschte Spiele anhaken, Kategorie wählen, **Ausgewählte Spiele übernehmen**.
4. Rot markierte Spiele lassen sich nicht übernehmen (z. B. Spieldatei fehlt oder JV-eigene Schnittstelle).

Die Punkte-Schnittstelle wird beim Import direkt aus der Spieldatei erkannt. Du kannst sie bei jedem Spiel unter „Bearbeiten“ ändern.

## 6. Activity-Mod-Spiele (nur falls vorhanden)

Spiele mit der Schnittstelle „Activity Mod“ senden ihre Punkte an `newscore.php` im Forum-Root.
Kopiere dafür die Datei `ext/arcadewelten/arcade/contrib/root/newscore.php` in den Forum-Root (neben die `index.php`).

**Umstieg von einer anderen Spielhalle (z. B. JV):** Alte Beiträge verlinken oft noch auf `arcade.php` (etwa `arcade.php?mode=stats&u=2` in alten „Top 10“-Beiträgen). Kopiere `ext/arcadewelten/arcade/contrib/root/arcade.php` ebenfalls in den Forum-Root: Spielerstatistiken führen dann zur Rekordseite des Mitglieds, alle anderen alten Links zur Spielhalle.
Unter ACP → Spielhalle → Einstellungen siehst du mit einem grünen Haken, ob sie richtig liegt.

## 7. Einstellungen

ACP → Erweiterungen → Spielhalle → **Einstellungen**:

| Einstellung | Empfehlung |
| --- | --- |
| Gäste dürfen freigegebene Spiele spielen | Ja – und einzelne Spiele per „für Gäste freigeben“ auswählen |
| Mindestspielzeit | 5 Sekunden (schnellere Ergebnisse kommen in die Prüfliste) |
| Hinweis „Spielhalle: Arcadewelten Arcade“ | gern an – Pflicht ist er nicht |
| Diagnose | nur zur Fehlersuche einschalten |
| Punkte (Ultimate Points) | Kosten, Rundenbelohnung, Saisonprämien – optional |
| Installationsdateien schützen | einschalten – sie sind Daten für die Spielhalle, von außen muss sie niemand aufrufen (nur Apache) |
| Strenger Modus für Spiele | anfangs aus. Eingeschaltet lädt der Browser Spieldateien nur vom eigenen Server, damit auch das draußen bleibt, was ein Spiel erst beim Spielen nachladen will. Braucht Apache mit mod_headers; bei nginx zeigt die Seite die Zeile für die Serverkonfiguration |
| Spiele zum Herunterladen anbieten | anfangs aus. Zusätzlich nötig sind das Recht „Kann Spiele aus der Spielhalle herunterladen“ und eine Freigabe pro Spiel in der Spieleliste – die meisten Spielhallen-Spiele sind fremde Werke. Braucht ZIP-Unterstützung in PHP |
| Hilfeseite zur Spielhalle | an; sie liegt in der Hilfe von phpBB unter `app.php/help/arcade`, ein Knopf in der Spielhalle führt hin |

Pro Kategorie kannst du ein **Bild** und ein **Passwort** setzen. Das Bild wählst du aus einer Liste: die 22 mitgelieferten, dazu alles, was du im Forum-Root in `images/arcade/cats/` ablegst – dieser Ordner liegt außerhalb der Erweiterung und übersteht jedes Update.
Pro Spiel kannst du **Mindestspielzeit**, **Höchstpunktzahl** und Punkte-Werte festlegen.

**Foren-Anbindung (ArcadeBot):** Unter **Einstellungen → Foren-Anbindung** trägst du einen Bot-Benutzer (z. B. „ArcadeBot“) und ein News-Forum ein. Dann werden neue Spiele und das Saisonergebnis automatisch als Themen gepostet; bei Kategorien kannst du ein eigenes News-Forum wählen (z. B. für Ü18). Bereits installierte Spiele postest du in der Spieleliste per Massenaktion „ins Forum posten“.

**Rechte:** Wer die Spielhalle benutzen darf, regelt das Benutzerrecht **„Kann die Spielhalle benutzen“** (ACP → Berechtigungen → Benutzer- oder Gruppenrechte, Reiter „Diverses“). Nach der Installation haben Gäste, registrierte Benutzer und Suchmaschinen (Gruppe „Bots“, sie sehen nur, was Gäste sehen) dieses Recht – es ändert sich also nichts, bis du es selbst anpasst. Eine Kategorie lässt sich außerdem auf bestimmte **Benutzergruppen** beschränken (z. B. eine Ü18-Kategorie nur für die Gruppe „Verifiziert“); alle anderen sehen sie dann gar nicht.

## 8. Datenschutzerklärung ergänzen

Ab Werk hängt die Spielhalle an die Datenschutzerklärung des Forums (`ucp.php?mode=privacy`) automatisch einen passenden Abschnitt an – du musst nichts tun. Abschalten kannst du ihn unter **Einstellungen → Abschnitt „Spielhalle“ in der Datenschutzerklärung**. Pflegst du eine eigene Datenschutzerklärung, findest du einen fertigen Textbaustein in `contrib/privacy.de.txt`.

## 9. Testen

1. Ein Spiel bis zum Ende spielen – danach muss die Bestenliste mit „Neuer persönlicher Rekord“ erscheinen.
2. Klappt das nicht: ACP → Einstellungen → **Diagnose** auf Ja, noch einmal spielen, dann ACP → Wartung → **Administrator-Protokoll** ansehen.
   - Kein Eintrag: Das Spiel hat keine Punkte gesendet.
   - Eintrag mit `super=…` / `arguments=`: Das Spiel sendet aus einer Funktion heraus → mit `contrib/tools/ruffle_function_geturl_patch.py` patchen (siehe README).
3. Diagnose danach wieder ausschalten.

## Update auf eine neue Version

1. ACP → Erweiterungen verwalten → „Arcadewelten Arcade“ **deaktivieren** (nicht „Arbeitsdaten löschen“!).
2. Den Ordner `ext/arcadewelten/` per FTP **löschen** und danach den neuen hochladen – nicht einfach drüberkopieren.
   Beim Überschreiben bleiben Dateien liegen, die es in der neuen Version nicht mehr gibt (vor allem im Template), und die können Fehler verursachen. Eigene Änderungen an Sprachdateien oder Templates vorher sichern.
3. Erweiterung wieder **aktivieren** – neue Datenbank-Felder werden automatisch angelegt.
4. ACP → Allgemein → **Cache leeren**.
5. **Eine Runde zur Probe.** Notiere dir vor dem Update bei einem Spiel, das schon läuft, den ersten Platz und dessen Punktzahl. Öffne dasselbe Spiel danach über die Spielhalle, spiel eine Runde zu Ende und lade die Seite neu.

Der letzte Schritt kostet zwei Minuten und sagt dir im Zweifel schon, wo es klemmt:

| Was du siehst | Wo es hakt |
| :--- | :--- |
| Das Spiel startet gar nicht | am Start – Spieldatei, Ruffle oder die Spielsitzung; mit der Bestenliste hat es nichts zu tun |
| Es läuft, aber nach der Runde steht kein neuer Eintrag da | an der Punkteübernahme |
| Der neue Eintrag ist da, der notierte erste Platz fehlt oder stimmt nicht | an der Anzeige oder den Daten, nicht an der Übernahme |

Steht das in einer Fehlermeldung mit dabei, fängt die Suche nicht bei null an. Gerade nach einem Update lohnt es sich, weil dabei zwei Dinge gleichzeitig passieren, die unabhängig voneinander schiefgehen können: Die Datenbank wird angepasst, und der Browser hält womöglich noch alte Spieldateien.

## Umstieg von JV phpBB Arcade

1. Datenbank sichern.
2. „phpBB Arcade“ und danach „JVA Core“ im ACP deaktivieren und jeweils **Arbeitsdaten löschen** wählen.
3. Per FTP `ext/jv/` löschen. Im Ordner `arcade/` nur `games/` und `gamedata/` behalten.
4. Diese Erweiterung installieren (Schritte 2–9).
5. Optional: `contrib/root/arcade.php` in den Forum-Root kopieren (neben die `index.php`). Alte Links aus Beiträgen wie `arcade.php?mode=stats&u=2` führen dann zur Rekordseite des Mitglieds, andere alte Spielhallen-Links zur Spielhalle. Nur nötig, wenn noch viele alte Beiträge solche Links enthalten.

Hinweis: Ein Flash-Spiel, dessen Spieldatei die eigene Schnittstelle von JV aufruft, funktioniert nur mit dem JV-Server und wird vom Import abgewiesen, der das auch als Grund nennt. Die HTML5-Pakete von JV werden gelesen und übernommen; ob ein solches Spiel Punkte speichert, hängt an der Schnittstelle, über die es meldet.

## Hilfe

Etwas klappt nicht? Frag im Support-Forum unter **Hilfe & Fehler**: https://arcadewelten.eu/phpBB2/viewforum.php?f=61
Dort hilft dir der Entwickler selbst; eine Anmeldung ist nicht nötig. Releases und Spiele-Pakete findest du unter **Ankündigungen & Downloads**: https://arcadewelten.eu/phpBB2/viewforum.php?f=60
Dir fehlt eine Funktion oder du wünschst dir ein bestimmtes Spiel? Das gehört in **Wünsche: Spiele & Funktionen** im selben Bereich – daraus wächst die Roadmap.

## Deinstallieren

ACP → Erweiterungen verwalten → deaktivieren → **Arbeitsdaten löschen**. Danach `ext/arcadewelten/` und ggf. `newscore.php` und `arcade.php` im Root löschen. Deine Spiele im Ordner `arcade/` bleiben erhalten.

**Auf einem Forum mit SQLite: bitte nicht „Arbeitsdaten löschen“ wählen.** Der Vorgang bricht mit einem Syntaxfehler bei `2` ab, und zwar mittendrin – ein Teil der Migrationen ist dann zurückgerollt, der Rest nicht, und ein zweiter Versuch kommt nicht weiter. Das ist phpBB selbst: Beim Entfernen einer Spalte schneidet es die Anweisung am nächsten Komma ab, und eine `DECIMAL(20,2)`-Spalte trägt eines in ihrem Typ; betroffen ist jede Erweiterung mit einer solchen Spalte.

Stattdessen auf SQLite: **deaktivieren und den Ordner `ext/arcadewelten/` löschen.** Das Forum läuft danach normal weiter, die Spielhallen-Adresse antwortet einfach mit 404 (einmal den Cache leeren). Wer die Spuren ganz entfernen will, löscht von Hand die Tabellen `*_aw_arcade_*`, die Einstellungen `aw_arcade_%` und die Migrationszeilen der Erweiterung in `phpbb_migrations`. Foren auf MySQL/MariaDB trifft das alles nicht.
