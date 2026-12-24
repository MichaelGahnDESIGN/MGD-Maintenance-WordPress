# Änderungsprotokoll

## [2.5.10] - 2026-12-24

- Neu: Baukasten 1.33.0: Die freiwillige Integritätsmeldung sendet nur noch einen Gesamt-Wert der Programmdateien (keine Dateinamen). Neu: Hinweise zu Lizenz und Diensten (MGD-HINWEISE.md). Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.5.9] - 2026-12-16

- Neu: Einmal am Tag wird geprüft, ob die Dateien des Plugins noch dem Original entsprechen. Weicht etwas ab, bekommst du einen Hinweis im Admin und eine E-Mail. Es wird nichts abgeschaltet. Baukasten 1.32.0.

## [2.5.8] - 2026-12-13

- Neu: Unter MGD Tools gibt es jetzt die Seite "Konfiguration". Du kannst Design und Texte deiner Wartungsseite als Datei sichern und wieder einspielen. Eingespielt wird in den Entwurf, live wird es erst, wenn du im Editor auf "Veröffentlichen" klickst. Vorher siehst du, was sich ändert. Der alte Stand wird als Snapshot gesichert (die letzten 10).
- Nicht in der Datei: Zugangsregeln (IP-Adressen, Rollen, Benutzer), Kontaktdaten und Links, Bilder, Markenname, Rückkehrzeit und Rechtstexte. Lizenzschlüssel und Zugangsdaten sind nie drin.
- Neuer Baukasten 1.26.0.

## [2.5.7] - 2026-12-13

- Neuer Baukasten 1.25.0: Wenn der Lizenzserver mal nicht erreichbar ist, bleibt Pro jetzt 7 Tage lang an (vorher 2 Tage). Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü, zum Beispiel bei zu vielen Domains.

## [2.5.6] - 2026-12-13

- Neues Design für MGD Tools: Das Menü hat jetzt Gruppen, die Lizenz-Seite ist übersichtlicher (Baukasten 1.24.0).
- "Pro buchen" erscheint nur noch, wenn du kein Pro hast. Mit Pro steht dort "Konto verwalten".

## [2.5.5] - 2026-12-12

- Neuer Kasten "MGD Tools" unter Dashboard > Aktualisierungen: nach MGD-Updates suchen und die Seite mit einem Klick im Lizenzsystem eintragen (Baukasten 1.23.0).
- Der Kasten zeigt, ob die Domain bestätigt ist und welche privaten Produkte noch keine Freigabe haben.
- Aufräumarbeiten.

## [2.5.4] - 2026-12-07

- Neuer Knopf „Pro buchen“ unter MGD Tools > Lizenz.
- Neuer Baukasten 1.22.7.

## [2.5.3] - 2026-12-03

- Link-Knöpfe anderer MGD-Plugins bleiben lesbar. Einstellungsseiten lassen sich nicht mehr seitlich schieben.

## [2.5.2] - 2026-12-03

- Farben nur noch Schwarz, Weiß und Rot (Elegant Gold heißt jetzt Elegant Dunkel). Einheitlicher MGD-Seitenkopf mit Hell/Dunkel.
- Fehler behoben: Die Suche auf der 404-Seite ging beim Speichern verloren.

## [2.1.3] - 2026-11-26

- MGD Tools: Plugins an- und abschalten, Lizenz je Plugin.

## In Arbeit für 2.1.1

- Neu unter „MGD Tools“: Das eigene Hauptmenü ist weg, die Einstellungen stehen jetzt unter MGD Tools › Maintenance (Reiter: Übersicht, Wartungsseite, Layouts & Design, Zugriffe, Fehlerseiten). Alte Adressen leiten automatisch um.
- Die Lizenz für die Pro-Szenen wird zentral unter MGD Tools › Lizenz eingetragen. Die Seite „Info und Updates“ gibt es nicht mehr, Updates und „Weitere Plugins“ stehen in MGD Tools.
- Einheitlicher Farbwähler (MGD Farbwähler) in allen Farbfeldern.
- Plugin-Kopf nach Norm, Icons 128 und 256, Baukasten 1.12.1.
- Aufgeräumt: alter GitHub-Updater, alter Admin-Tools-Baustein und eigene Plugin-Listen-Links entfernt.

## 0.10.0 – 24.11.2026

- Nachtstudio flackerte: Die Lichtkreise („Bokeh“) sprangen mit jedem Bild ein Stück weiter. Jetzt schweben sie ruhig.
- Rechtstexte: Standard ist jetzt ein Link im Footer, der den Text in einem Fenster (Modal) öffnet. Alternativ „Als Text zeigen“: Der Text steht zentriert unter dem Inhalt. Die Haken „Im Footer“ und „Als Modal“ sind durch die Auswahl „Anzeige“ ersetzt. Alte Einstellungen werden übernommen. Aktive Rechtstexte ohne Inhalt werden nicht mehr angezeigt.
- Hintergrundbild: Darstellung einstellbar (Ausschnitt, gestreckt, ganz sichtbar, wiederholen, Originalgröße) und Ausrichtung (Mitte, oben, unten, links, rechts und die Ecken). Gilt für alle Designs. Standard bleibt Ausschnitt in der Mitte, bestehende Seiten sehen gleich aus. Die Pro-Szene „Collage“ zeigt das Bild bewusst als Polaroid und behält ihre eigene Darstellung.

## 0.9.3 – 23.11.2026

- Wenn eine Pro-Szene ohne gültige Lizenz auf eine Free-Szene zurückfällt, bleibt der Text jetzt lesbar. Passt die Textfarbe der Pro-Szene nicht zum Hintergrund, wird automatisch eine helle oder dunkle Schrift verwendet.
- Betrifft vor allem „Märchenbuch“, das auf „Atelier“ zurückfällt. Eigene Farben in Free-Szenen bleiben unverändert.

## 0.9.2 – 23.11.2026

- Baukasten aktualisiert: Der Knopf „Installieren“ unter „Weitere Plugins“ wird jetzt vom Baukasten selbst angemeldet. Dateinamen für Slider und MichaTheme-Plugin werden erkannt.
- Keine sichtbaren Änderungen, Pro-Szenen unverändert.

## 0.9.1 – 22.11.2026

- „Weitere Plugins“ im neuen Design der MGD Plugin-Kollektion: Bilder, Kategorien, Suche, Filter und Details-Fenster. Kostenlose Plugins lassen sich mit einem Klick installieren (nie automatisch aktiviert).
- Die alte Seite „Weitere Plugins“ ist entfernt. Die Liste steht jetzt auf der Seite **Info und Updates**.
- Pro-Szenen unverändert.

## 0.9.0 – 21.11.2026

- **Pro-Szenen:** 8 zusätzliche Szenen (Märchenbuch, Nordlicht, Neon, Countdown-Bühne, Zeitung, Weltall, Zen, Collage) mit einer Pro-Lizenz von theme.michael-gahn.de.
- Lizenzfeld auf der Seite **Info und Updates**.
- Die Pro-Szenen kommen geschützt vom Server: digital unterschrieben, an die Domain gebunden, höchstens 7 Tage gültig. Danach holt das Plugin sie automatisch neu.
- Ohne Lizenz erscheinen die Pro-Szenen als Karte mit Schloss.
- Endet die Lizenz, werden die Pro-Dateien gelöscht und eine veröffentlichte Pro-Szene wechselt automatisch auf eine ähnliche Free-Szene. Die Wartungsseite bleibt immer erreichbar.

## 0.8.0 – 21.11.2026

- **Brückenversion:** Updates kommen jetzt von theme.michael-gahn.de (geprüft mit Größe und SHA-256), nicht mehr direkt von GitHub.
- Neue Seite **Info und Updates** mit Version, Update-Stand, „Weitere Plugins“ und dem Schalter „Installation melden“.
- Der alte GitHub-Updater und die alte Plugin-Liste sind abgeschaltet. Alte Update-Zwischenspeicher werden einmal aufgeräumt.
- Beim Löschen meldet sich das Plugin bei theme.michael-gahn.de ab.
- Alle Einstellungen der Wartungsseite bleiben erhalten.

## 0.7.0 – 21.11.2026

- Neue **Effekte** für die Wartungsseite: Regen, Schnee, Lichter (Glühwürmchen), Partikel (Sternenstaub), Lichtkugeln, Funken und Nebel.
- Stärke einstellbar: leicht, mittel oder stark. Die Live-Vorschau zeigt den Effekt sofort.
- Die Effekte laufen nur im Browser, ohne fremde Dateien. Sie pausieren, wenn der Tab nicht sichtbar ist, und sind bei „Bewegung reduzieren“ aus.
- Drei Vorlagen bringen passende Effekte mit: Elegant Gold (Funken), Nachtstudio (Lichtkugeln), Verspielter Moment (Sternenstaub).
- Standard bleibt „Kein Effekt“, bestehende Seiten ändern sich nicht.

## 0.6.0 – 21.11.2026

- Fünf neue, klar unterschiedliche Szenen für die Vorlagen:
  - **Elegant Gold → Kino:** Bild als Vollbild-Bühne, großer Titel wie im Film.
  - **Ruhiges Atelier → Atelier:** Bild füllt die linke Hälfte, Text rechts.
  - **Minimalistisch Hell → Raster:** riesige Überschrift, Bild versetzt gerahmt.
  - **Nachtstudio → Glas:** Glaskarte über langsam wandernden Leuchtflächen.
  - **Verspielter Moment → Bloom:** runde Karte, schwebende Farbkleckse.
- Jede Szene sieht auch ohne eigenes Bild gut aus (Verläufe, Formen, Muster).
- Neue Einstellung **Bildwirkung**: dezent, ausgewogen oder kräftig.
- Die bisherigen vier Layouts bleiben wählbar. Bestehende Seiten sehen nach dem Update unverändert aus.
- Bei „Bewegung reduzieren“ im System laufen keine Animationen.

## 0.5.9 – 21.11.2026

- Fehler behoben: Ein SVG-Logo aus der Mediathek führte beim Speichern zur Fehlerseite „nur passende lokale Mediathek-Dateien sind erlaubt“. SVG ist jetzt für Logo, Hintergrund und Gimmick erlaubt. Die Datei wird nur als Bild eingebunden.
- Die Mediathek zeigt bei der Bildauswahl nur noch Formate, die auch gespeichert werden können (JPG, PNG, WebP, GIF, AVIF, SVG).
- Die Fehlermeldung nennt jetzt die erlaubten Formate.

## 0.5.8 – 27.10.2026

- Icons und Hintergründe der Karten unter „Weitere Plugins“ kommen jetzt aus theme.michael-gahn.de. Der Server holt sie einmal und speichert sie lokal; der Browser lädt nichts extern. Ohne Bild bleibt das mitgelieferte Motiv.
- Versionen werden ohne führendes „v“ angezeigt.

## 0.5.7 – 25.10.2026

- Produktname im Backend auf **MGD Maintenance Studio** vereinheitlicht.
- Vorlage „Verspielter Moment“ ergänzt; die fünf Vorlagen unterscheiden sich sichtbar in Layout, Farbe und Stil.
- Optionales Gimmick-Bild aus der lokalen Mediathek mit Position und sanfter Animation ergänzt. Bei reduzierter Bewegung bleibt es statisch.

## 0.5.6 – 24.10.2026

- Sieben eigene Kartenmotive, lokal als kleine WebP-Dateien eingebunden.
- Lesbare Kategorie-/Versionsschilder, dekorative Bilder ohne Screenreader-Dopplung und Systemfarben-Unterstützung.
- Neue Katalogansicht auch bei zuerst geladenen älteren MGD-Plugins.

## 0.5.2

- Die WordPress-Anmeldeseite zeigt bei Fehlern einheitlich „Die Anmeldung war nicht möglich. Bitte prüfe deine Eingaben.“
- Konkrete Hinweise auf unbekannte E-Mail-Adressen, Benutzernamen oder falsche Passwörter entfallen. Die Funktion gilt bei aktivem Plugin unabhängig vom Wartungsstatus.
- Authentifizierung, interne Fehlercodes, Sicherheits-Sperren und Informationsmeldungen bleiben unverändert; keine zusätzlichen Einstellungen oder Datenspeicherung.

## 0.5.1

- Die Statusplakette auf der öffentlichen Website wird für Administratoren zum geschützten AN/AUS-Schalter.

## 0.5.0

- Markenbereich wahlweise mit Text, Logo oder beidem.
- Ausgewähltes Logo und Hintergrundbild als Vorschau statt als technische Medien-ID.
- Wartungsmodus-Schalter im Kopf aller Pluginbereiche; eigener Hauptmenüeintrag steht am Ende der WordPress-Navigation.
- Speichern unterdrückt den Verlassen-Hinweis zuverlässig; vier Vorlagen erläutern ihren jeweils unterschiedlichen Layoutaufbau.

## 0.4.0

- Eigenes WordPress-Hauptmenü mit Übersicht, Wartungsseite, Layouts & Design, Zugriffen, Fehlerseiten und Updates.
- Dashboard mit Wartungsstatus, Entwurfsstand und klar getrennten Aktionen.
- Vier Wartungsseiten-Layouts, vier Vorlagen, Farb-, Logo- und Hintergrundeinstellungen.
- Geschützte Live-Vorschau mit Desktop-/Mobilansicht und direkter Medienaktualisierung.
- Bestehende Einstellungen behalten das bisherige Editorial-Layout.


## 0.3.2

- Neues Untermenü unter Einstellungen für getrennte 404- und 403-Seiten.
- Drei Vorlagen pro Fehlerseite, eigene Texte, Farben und optionale Suche bei 404.
- Entwurf, geschützte Vorschau und ausdrückliche Veröffentlichung; neue Seiten bleiben zunächst ausgeschaltet.
- Wartungsmodus hat Vorrang. Anmeldung, Admin, REST und Server-403 bleiben unberührt.

## 0.3.1

- Öffentliches Repository MGD-Maintenance-WordPress als Updatequelle vorbelegt.
- Lokale PNG-Icons für Pluginliste und WordPress-Updateinformationen ergänzt.
- GitHub-Prüfung bleibt bis zur bewussten Aktivierung ausgeschaltet.

## 0.3.0

- Optionale GitHub-Releases über native WordPress-Aktualisierungen.
- Getrennte Updateeinstellungen, manuelle Prüfung, Fehler- und Versionsanzeige.
- Lokales Wartungs-Icon in Kopfzeile und Pluginliste, Einstellungen-Link und Detailfenster.
- Ruhige Kartenoberfläche nach dem Vorbild der MGD AI Kennzeichnung.
- Strenge Release- und URL-Prüfung, positive und negative Zwischenspeicherung.

## 0.2.0 – 22.10.2026

Gestaltung nach ECC Frontend Design Direction überarbeitet: linksbündige Wartungsmitteilung, direkte Standardtexte, zurückhaltende Farben und neue Vorlagenwerte. Schmuckstern, Werbeslogan und große Standardkarte entfernt. Backend an WordPress-Einstellungen angelehnt; Statuszeilen statt Kennzahlenkarten. Tabellenbreiten, Tastatur-Tabs, Farbkontrast und lange Texte geprüft. Bestehende gespeicherte Einstellungen und Sicherheitsregeln bleiben erhalten. Lokale Screenshots und ECC-Prüfdatensatz ergänzen die Dokumentation. Kein Live-Einsatz.

## 0.1.0 – 22.10.2026

Lokale Erstimplementierung von MG Maintenance Studio mit getrenntem Entwurfs-, Veröffentlichungs- und Wartungsstatus. Designeditor, drei lokale Vorlagen, geschützte Vorschau, Rechtstextdialoge, Kontaktlinks, Countdown, IP-/Proxy- und Benutzerregeln, Crawlerhinweise, Rückfall- und Löschfunktionen. Neue lokale Integrations- und Browserprüfungen sowie deutschsprachige Betreiber- und Datenschutzdokumentation. Kein Live-Deployment, keine Veröffentlichung, keine Kundenverbindung.
