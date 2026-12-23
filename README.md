<p align="center"><img src="mg-maintenance-studio/assets/icon-256.png" width="88" height="88" alt="MG Maintenance Studio – Plugin-Icon"></p>
<h1 align="center">MG Maintenance Studio</h1>
<p align="center"><strong>Eine gute Wartungsseite gehört zur Website.</strong><br>Gestalten, geschützt prüfen und bewusst veröffentlichen – direkt in WordPress.</p>
<p align="center"><a href="https://github.com/MichaelGahnDESIGN/MGD-Maintenance-WordPress/releases/latest">Plugin herunterladen</a> · <a href="https://github.com/MichaelGahnDESIGN/MGD-Maintenance-WordPress/wiki">Handbuch & Wiki</a> · <a href="SECURITY.md">Sicherheit</a> · <a href="CHANGELOG.md">Changelog</a></p>

![Plugin prüfen](https://github.com/MichaelGahnDESIGN/MGD-Maintenance-WordPress/actions/workflows/check.yml/badge.svg)

**WordPress ab 6.5 · PHP ab 8.1 · Version 2.5.9 · Deutsch · GPL-2.0-or-later**

## Neu in 2.5.8

- Neue Seite **MGD Tools > Konfiguration**: Design und Texte deiner Wartungsseite als Datei sichern und wieder einspielen.
- Eingespielt wird in den **Entwurf**. Live wird es erst, wenn du im Editor auf "Veröffentlichen" klickst.
- Nicht in der Datei: Zugangsregeln (IP-Adressen, Rollen, Benutzer), Kontaktdaten und Links, Bilder, Markenname, Rückkehrzeit und Rechtstexte.

MG Maintenance Studio ersetzt die öffentliche Ansicht während Wartungsarbeiten durch eine eigene, anpassbare Seite. Besucher erhalten eine verständliche Mitteilung; berechtigte Personen können weiter an der Website arbeiten. Farben, Typografie, Logo, Kontaktmöglichkeiten und Rechtstexte werden im WordPress-Backend gepflegt.

Das Plugin kommt ohne Konto bei einem Drittanbieter, Lizenzschlüssel oder externe Schriftbibliotheken aus. GitHub-Updates sind optional und anfangs ausgeschaltet. Das öffentliche Repository heißt **MGD-Maintenance-WordPress**; der installierbare Pluginordner heißt **mg-maintenance-studio**.

![Wartungsseite mit der Vorlage Ruhiges Atelier](docs/images/wartungsseite-atelier.png)
*Beispiel aus der lokalen Testinstallation. Texte, Farben, Medien und Abstände lassen sich anpassen.*

## Schnellstart

1. Unter [Releases](https://github.com/MichaelGahnDESIGN/MGD-Maintenance-WordPress/releases/latest) die Datei **mg-maintenance-studio-2.5.2.zip** herunterladen. Für spätere Versionen das entsprechend benannte Plugin-ZIP verwenden, nicht „Source code“.
2. In WordPress **Plugins → Installieren → Plugin hochladen** öffnen, ZIP auswählen und das Plugin aktivieren. Die erste Aktivierung schaltet den Wartungsmodus noch **nicht** ein.
3. Unter **MGD Tools → Maintenance** Texte, Design und Zugangsregeln einrichten.
4. **Entwurf speichern**, dann die geschützte Vorschau öffnen und die Darstellung prüfen.
5. **Einstellungen veröffentlichen** ausdrücklich bestätigen. Anschließend den **Wartungsmodus aktivieren** separat bestätigen.
6. Die Website ausgeloggt oder in einem privaten Browserfenster aufrufen. Bei vorgeschaltetem Cache/CDN auch dort die neue Ausgabe prüfen.

Vor einer produktiven Installation zuerst auf einer Testwebsite prüfen und Dateien sowie Datenbank sichern. Es wurde keine bestimmte Kundenumgebung freigegeben.

## Was das Plugin mitbringt

| Bereich | Möglichkeiten |
|---|---|
| Gestaltung | Vier Vorlagen mit vier Seitenlayouts, Markenbereich als Text, Logo oder beides, sichtbare lokale Medienvorschauen, Farben, Systemschriften oder vorhandene lokale WOFF2-Dateien, Ausrichtung, Container und geräteabhängige Abstände |
| Inhalte | Marke, Überschrift, Beschreibung, Zusatzhinweise, Kontaktlinks und geplanter Rückkehrzeitpunkt |
| Vorschau | Administratorzugang, kurzlebiger Einmal-Token und unmittelbare Vorschau vieler Text- und Designänderungen |
| Veröffentlichung | Getrennter Entwurf, veröffentlichter Stand und Wartungsschalter; ein vorheriger Stand zur Wiederherstellung |
| Statusschalter | Sichtbar im Plugin-Backend und, wenn die Statusplakette aktiviert ist, auch auf der öffentlichen Website ausschließlich für Administratoren |
| Anmeldehinweise | Neutrale Fehlermeldung ohne Unterscheidung zwischen unbekanntem Konto und falschem Passwort; bei aktivem Plugin auch ohne eingeschaltete Wartungsseite |
| Zugänge | Separate Administrator-Ausnahme, Benutzer-/Rollenregeln, IPv4-/IPv6-Adressen und begrenzte CIDR-Netze |
| Rechtstexte | Bis zu fünf eigene Textblöcke, Footerlinks, Dialoge oder ausdrücklich freigegebene WordPress-Seiten |
| Fehlerseiten | Getrennte 404- und 403-Seiten mit drei Vorlagen, Texten, Farben, Entwurf und Vorschau |
| Suchmaschinen | HTTP 503 als Standard, Retry-After, noindex-Header und optional virtuelle robots.txt-Regeln |
| Updates | Öffentliche GitHub-Releases im normalen WordPress-Updateablauf, eigenes Icon und Plugin-Details |

## Drei Schritte, drei unterschiedliche Wirkungen

| Aktion | Wirkung auf Besucher |
|---|---|
| **Entwurf speichern** | Noch keine Änderung der veröffentlichten Wartungsseite |
| **Einstellungen veröffentlichen** | Neuer Stand wird bei bereits aktivem Wartungsmodus sofort sichtbar |
| **Wartungsmodus aktivieren/deaktivieren** | Schaltet zwischen Wartungsansicht und normaler Website um |

Ein Countdown ist nur eine Anzeige. Er beendet den Wartungsmodus nicht automatisch. Bei Deaktivierung des Plugins endet dessen Ausgabe; der gespeicherte Wartungsstatus bleibt erhalten. Eine spätere Reaktivierung kann deshalb die zuvor eingeschaltete Wartungsseite wieder anzeigen.

## Vier Vorlagen und vier Seitenlayouts

**Elegant Dunkel** verwendet eine großzügige redaktionelle Ansicht. **Minimalistisch Hell** zentriert die Mitteilung. **Ruhiges Atelier** teilt Text und Zusatzinformationen in zwei Bereiche. **Nachtstudio** stellt die Botschaft wie ein dunkles Poster dar. Jede Vorlage lässt sich mit Farben, Logo, Hintergrund und Abständen weiter gestalten.

Vorlagen ändern Designwerte im Formular. Eigene Texte und Freigaben bleiben erhalten. Bilder und Schriften müssen aus der lokalen Mediathek und vom selben Ursprung wie die Website stammen. Das Plugin schaltet keine zusätzlichen Upload-Dateitypen frei.

Viele Texte, Farben und Abstände werden direkt in der geöffneten Vorschau aktualisiert. Ein neu ausgewähltes Logo oder Hintergrundbild wird ebenfalls direkt angezeigt. Kontaktlinks, Countdown und Rechtstexte benötigen Speichern und erneutes Öffnen. [Mehr zur Gestaltung →](docs/wiki/Design-und-Vorschau.md)

## MGD Tools: Updates, An/Aus und Lizenz

Alle MGD-Plugins haben **einen gemeinsamen Platz** in WordPress: das Menü **MGD Tools**.

1. **MGD Tools** im WordPress-Menü öffnen.
2. Dort steht jedes MGD-Plugin in einer Liste. Mit **Aktivieren** oder **Deaktivieren** schaltest Du es an oder aus, ohne extra zur Plugin-Seite zu gehen.
3. Unter **Lizenz** siehst Du für jedes Plugin, ob es eine Lizenz hat. Dieses Plugin läuft kostenlos. Nur **Maintenance Pro** (zusätzliche Szenen) braucht einen Schlüssel.
4. Neue Versionen meldet WordPress wie gewohnt unter **Plugins** oder **Dashboard → Aktualisierungen**. Ein Klick auf **Jetzt aktualisieren** reicht.

Die Maintenance-Einstellungen findest Du unter **MGD Tools → Maintenance**. Alte Adressen (zum Beispiel „Maintenance Studio → Updates“) leiten automatisch dorthin um. [Updateablauf und Rückfall →](docs/wiki/Updates-und-Releases.md)

## Datenschutz und Sicherheitsgrenzen

Die eigenständig gerenderte Wartungsseite lädt nur lokale Ressourcen. Das Plugin betreibt kein Kontaktformular, versendet keine E-Mails, setzt keine eigenen Besucher-Cookies und enthält keine Telemetrie. Aktivierte Updateprüfungen verbinden den Server mit GitHub; dabei werden unter anderem Server-IP und Pluginversion technisch übertragen.

Schreibaktionen benötigen WordPress-Berechtigungen und eine aktionsbezogene Nonce. Texte und Designwerte werden geprüft; Rechtstexte erlauben nur begrenztes HTML. Vorschau-Tokens werden als Hash gespeichert und an das angemeldete Konto sowie dessen Sitzung gebunden.

**Wartung ersetzt keine Zugriffssicherung auf Serverebene.** Direkte Dateien, XML-RPC, vorgelagerte Caches und externe Dienste werden nicht abgeschirmt. Login, Backend, Cron, AJAX und authentifizierte REST-Aufrufe behalten ihre eigenen WordPress-Berechtigungen. Anonyme REST-Webhooks können während der Wartung blockiert werden.

Der Updater prüft Quelle, Version und Paketadresse. Eine unabhängige kryptografische Paketsignatur wird bislang nicht geprüft. Die Sicherheit des GitHub-Kontos und der Release-Rechte bleibt deshalb wichtig.

[Datenschutz →](docs/wiki/Datenschutz.md) · [Sicherheitskonzept →](docs/wiki/Sicherheit.md) · [Konkreter Prüfbericht →](docs/SECURITY-AUDIT.md)

## Handbuch und Hilfe

| Ich möchte … | Anleitung |
|---|---|
| Das Plugin installieren und erstmals einrichten | [Installation und erste Schritte](docs/wiki/Installation.md) |
| Design, Medien oder die Vorschau verstehen | [Design und Vorschau](docs/wiki/Design-und-Vorschau.md) |
| Zugriff für mich oder mein Team freigeben | [Zugriffe und IP-Freigaben](docs/wiki/Zugriffe.md) |
| Impressum, Datenschutz und Kontakt einrichten | [Rechtstexte und Kontakt](docs/wiki/Rechtstexte-und-Kontakt.md) |
| Updates installieren oder eine Version zurücknehmen | [Updates und Releases](docs/wiki/Updates-und-Releases.md) |
| Einen Fehler eingrenzen | [Fehlerbehebung](docs/wiki/Fehlerbehebung.md) |
| Daten entfernen oder frühere Einstellungen wiederherstellen | [Betrieb und Wiederherstellung](docs/wiki/Betrieb-und-Wiederherstellung.md) |
| Am Plugin arbeiten oder Tests nachvollziehen | [Entwicklung und Tests](docs/wiki/Entwicklung-und-Tests.md) |

Das vollständige [GitHub-Wiki](https://github.com/MichaelGahnDESIGN/MGD-Maintenance-WordPress/wiki) enthält das Handbuch mit Seitennavigation. Eine Kopie liegt weiterhin im Repository. Die Wiki-Quelldateien befinden sich unter `docs/wiki/`.

## Entwicklung

```text
mg-maintenance-studio/   Installierbares Plugin
  includes/             Validierung, Zugriff, Vorschau, Ausgabe und Verwaltung
  templates/            Admin- und Wartungsansicht
  assets/               Lokales CSS, JavaScript und Icons
  presets/              Vier Designvorlagen
  docs/                 Mitgelieferte technische Betriebsdokumentation
docs/wiki/              Ausführliches Handbuch
scripts/                Paketbau und Dokumentationsprüfung
tests/                  Isolierte Integrations-, Browser- und Sicherheitstests
```

Zur Laufzeit sind weder Composer noch Node.js erforderlich. Composer wird ausschließlich für lokale Qualitätswerkzeuge eingesetzt.

```bash
python3 scripts/check-docs.py
find mg-maintenance-studio -name '*.php' -exec php -l {} \;
node --check mg-maintenance-studio/assets/admin.js
node --check mg-maintenance-studio/assets/frontend.js
node --check mg-maintenance-studio/assets/preview.js
python3 scripts/build-package.py
```

[Tests reproduzieren](tests/README.md). Integrationstests ausschließlich gegen die dafür angelegte wegwerfbare Installation ausführen. Sie verändern absichtlich Testdaten und sind nicht für eine vorhandene Website gedacht.

## Aktueller Stand

Version 2.3.0 bringt MGD Tools mit An-/Aus-Schalter und Lizenz-Anzeige je Plugin. Frühere Versionen ergänzten den Markenmodus, Medienkarten, einen kopfseitigen Wartungsschalter und präziser beschriebene Layoutvorlagen. Die automatischen Prüfungen bestätigen Syntax, abgesicherte Speicherung, Preset-Kompatibilität und Paketstruktur. Die frühere lokale WordPress-Sichtprüfung deckt Dashboard, Designeditor und Medienvorschau ab; die neuen Bedienelemente benötigen noch eine erneute Prüfung in einer isolierten WordPress-Installation. Ein Kunden-Theme-/Divi-/Shield-/CDN-Test, ein vollständiges Screenreader-Audit und eine reale Multisite-Abnahme sind damit nicht belegt. Das Plugin enthält keine fertigen Rechtstexte und gibt kein pauschales Rechts- oder Barrierefreiheitsversprechen.

Fehler ohne sensible Daten können über [GitHub Issues](https://github.com/MichaelGahnDESIGN/MGD-Maintenance-WordPress/issues) gemeldet werden. Für Sicherheitsprobleme gilt die [Security Policy](SECURITY.md).

Entwickelt von **Michael Gahn DESIGN**. Quellcode unter [GPL-2.0-or-later](mg-maintenance-studio/LICENSE).

## 0.5.3 – Plugin-Verwaltung

Separate Update-Prüfung, Plugin-Links und ergänzte lokale Details. [Anleitung](docs/WORDPRESS-VERWALTUNG.md).

## 0.5.4 – Neue Plugin-Kollektion

Die bisherige Empfehlungstabelle wird zur Plugin-Kollektion mit eigenen Icons, vollständigen Beschreibungen, Suche, Kategorie-, Status- und Preisfiltern. Details öffnen sich im Dialog; Installationen bleiben ausdrücklich bestätigt und aktivieren kein Plugin automatisch. Die Übersicht funktioniert auch mit noch älteren MGD-Katalog-Verbrauchern.

![Plugin-Kollektion – lokale Vorschau mit Testdaten](docs/plugin-katalog-vorschau.png)

[Gestaltung, Datenquelle, Sicherheit und Prüfung](docs/PLUGIN-KATALOG.md). Der externe Katalog gehört zur GitHub-Ausgabe; die getrennten WordPress.org-Kandidaten bleiben unverändert.

## 0.5.5 – Updateanzeige nach der Installation

Die Übersicht vergleicht zwischengespeicherte WordPress-Updateangebote zusätzlich mit der tatsächlich installierten Version. Gleiche, ältere oder fehlende Versionsangaben zeigen keine erneute Updateaktion. Sieben Regressionstests sichern diesen Zustand und die Rechteprüfung ab.

### Eigene Motive in der Plugin-Kollektion

Sieben passende, lokal mitgelieferte Hintergrundbilder ergänzen die Plugin-Karten. Icons, Suche und Filter bleiben erhalten. [Gestaltung und Herkunft](docs/PLUGIN-KATALOG.md#kartenmotive--24102026).

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Dieses Plugin steht unter der [GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html). Den vollständigen Text enthält die Datei [LICENSE](LICENSE).

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->


## Lizenzvertrag und Dienste (Entwurf)

Lizenz: GPL-2.0-or-later, siehe `LICENSE`. Hinweise zu Marke, Namensnennung und dem offiziellen Update-Service: `MGD-HINWEISE.md`. Updates und Support gibt es optional über ein Konto auf https://theme.michael-gahn.de (Bedingungen: /nutzungsbedingungen, ab Veröffentlichung). Ohne Konto läuft das Produkt weiter.

_Entwurf, anwaltlich zu prüfen._
