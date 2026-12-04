# Mitarbeiterverzeichnis für TYPO3

[English](README.md) | [Deutsch](README.de.md)

Eine TYPO3-Extension zur Verwaltung von Mitarbeiterprofilen und zur Darstellung eines durchsuchbaren und filterbaren Mitarbeiterverzeichnisses.

> **Projektstand:** Version **1.5.1** ist die aktuelle stabile Version. Sie korrigiert die Cache-Invalidierung beim Bearbeiten und erstmaligen Anlegen von Übersetzungen für Funktionen und Abteilungen. Die Release-Prüfung wurde am 4. Dezember 2026 in drei Installationen im Composer- und Classic Mode mit ein- und mehrsprachigen Konfigurationen erfolgreich abgeschlossen.

## Funktionen

* Mitarbeiterprofile mit Anrede/Titel, Vor- und Nachnamen, Foto, Kontaktdaten, Raum, Standort, Sprechzeiten und Rich-Text-Beschreibung.
* Eigene Datensätze für Abteilungen und Funktionen.
* Drei Plugin-Varianten: kombiniertes Mitarbeiterverzeichnis (LIST + SHOW), eigenständige Mitarbeiterliste (LIST) und eigenständige Detailansicht (SHOW).
* Suche nach Nachnamen, Filter nach Abteilung und Funktion sowie alphabetischer A–Z-Filter. Die Auswahllisten enthalten nur Abteilungen und Funktionen, die Mitarbeitern zugeordnet sind.
* Standard-Kartenraster oder Gruppierung nach Abteilungen mit optionaler individueller Abteilungsreihenfolge, Abteilungsbeschreibungen und Links sowie einem durchgehenden Raster ohne Abteilungsüberschriften.
* Zeitgesteuerte Veröffentlichung und Zugriffsbeschränkungen über Frontend-Benutzergruppen.
* Konfigurierbare Filter, Karteninhalte, Fotos, Platzhalter und Frontend-Beschriftungen.
* Integration über ein TYPO3 Site Set mit Standalone- oder Bootstrap-orientiertem CSS.
* Deutsche, englische und russische Oberflächenübersetzungen sowie plattdeutsche Frontend-Beschriftungen.

### Neu in Version 1.5.1

Version 1.5.1 ist ein Bugfix-Release zur Verbesserung der
Cache-Invalidierung bei mehrsprachigen Datensätzen.

- Änderungen bestehender Funktions- und Abteilungsübersetzungen
  werden automatisch im Frontend berücksichtigt.
- Auch erstmalig angelegte Übersetzungen werden ohne manuelles
  Leeren des Frontend-Caches berücksichtigt.
- Die Korrekturen betreffen die LIST- und SHOW-Ansicht
  einschließlich der Filter.
- Es sind keine Datenbankschemaänderungen oder zusätzlichen
  Konfigurationseinstellungen erforderlich.

### Neu in Version 1.5.0

* Übersetzung von Mitarbeiter-, Abteilungs- und Funktionsdatensätzen über den TYPO3-Übersetzungsworkflow.
* Optionale individuelle TYPO3-Detailseiten, die für jede Sprachversion eines Mitarbeiters separat konfiguriert werden können.
* Verbesserte Cache-Behandlung bei zeitgesteuertem Veröffentlichungsbeginn und -ende von Mitarbeitern.
* Russische Oberflächenübersetzungen und korrigierte XLIFF-Namensräume in den Sprachdateien.

## Vorschau

[![Vorschau des Mitarbeiterverzeichnisses mit Suchfiltern und Mitarbeiterkarten](Documentation/Images/employee-preview.png)](Documentation/Images/employee-preview.png)

## Systemvoraussetzungen

* TYPO3 **ab 14.3 und unterhalb von 15.0** (entsprechend den Composer-Versionsbedingungen).
* Eine zur TYPO3-Installation passende PHP- und Datenbankversion.
* TYPO3 Core, Extbase und Fluid (`typo3/cms-core`, `typo3/cms-extbase`, `typo3/cms-fluid`).
* Eine eingerichtete TYPO3-Website mit Site-Konfiguration, Dateispeicher und funktionierender Bildverarbeitung.

## Installation

### Installation mit Composer (vorgesehener Installationsweg)

Der Composer-Paketname lautet `dirk-lehmann/employee-directory`, der TYPO3-Extension-Key `employee_directory`.

Für eine reguläre Installation der neuesten kompatiblen stabilen Version im Hauptverzeichnis des TYPO3-Projekts ausführen:

```bash
composer require dirk-lehmann/employee-directory
```

Unter DDEV dem Befehl `ddev` voranstellen. Nach der Installation das TYPO3-Extension-/Datenbank-Setup durchführen, beispielsweise unter DDEV mit:

```bash
ddev exec vendor/bin/typo3 extension:setup
```

**Erfolgreich getestete Installation über GitHub-VCS (TYPO3 14.3.10, DDEV, 23.10.2026):** Im Hauptverzeichnis des TYPO3-Projekts das öffentliche Git-Repository registrieren und die Entwicklungsversion installieren:

```
composer config repositories.employee-directory vcs https://github.com/dirklehmann68/employee-directory
composer require "dirk-lehmann/employee-directory:@dev"
```

Unter DDEV beiden Befehlen `ddev` voranstellen. Anschließend das oben beschriebene Extension-/Datenbank-Setup durchführen.

Dieser Installationsweg über GitHub wurde in einem frischen Composer-Projekt überprüft. **Dies beschreibt den damals getesteten Entwicklungsweg; für veröffentlichte Versionen ist die reguläre Composer-Installation vorzuziehen.**

**Alternative: lokaler Quellcode-Checkout.** Das Verzeichnis als Composer-Path-Repository in der `composer.json` des **TYPO3-Hauptprojekts** eintragen (Pfad an die eigene Umgebung anpassen):

```
{
  "repositories": [
    {
      "type": "path",
      "url": "./packages/employee_directory",
      "options": { "symlink": true }
    }
  ]
}
```

Anschließend im Hauptverzeichnis des TYPO3-Projekts ausführen:

```
composer require dirk-lehmann/employee-directory:@dev
```

`@dev` kennzeichnet die aktuelle Entwicklungsversion – sowohl bei GitHub-VCS als auch bei lokalen Path-Repositories. Es ist keine Empfehlung für eine produktive Veröffentlichung. Sobald ein getaggtes Release über ein Composer-Repository veröffentlicht wurde, sollte dessen reguläre Versionsnummer verwendet werden. **Die oben gezeigten `@dev`-Befehle sind für Entwicklungsinstallationen gedacht.**

Nach der Installation den Datenbank-/Schema-Abgleich über `extension:setup` oder die TYPO3-Backend-Werkzeuge durchführen. Das Hinzufügen des Composer-Pakets allein garantiert nicht, dass alle Tabellen angelegt sind. Beim frischen DDEV-Test wurde anschließend bestätigt, dass das Datenbankschema aktuell ist.

### Installation ohne Composer (Classic Mode) – ZIP-Upload erfolgreich getestet

**Ursprünglicher ZIP-Installationstest:** TYPO3 14.3.7, klassische Installation ohne Composer auf ALL-INKL, Extension `employee_directory` Version 1.0.0 (14.10.2026). **Zusätzlicher Aktualisierungstest:** Am 07.11.2026 wurde eine vorhandene Version 1.0.1 auf as-sura.de über den TYPO3 Extension Manager direkt aus dem TER erfolgreich auf **1.1.0** aktualisiert.

1. Eine ZIP-Datei erstellen, in der `composer.json`, `Classes/`, `Configuration/` und `Resources/` **direkt auf der obersten Archivebene** liegen – nicht innerhalb eines zusätzlichen Ordners `employee_directory/`.
2. Im TYPO3-Backend unter **System → Einstellungen → Extension Configuration → extensionmanager** die Option **„Install extensions automatically after download from TER or file upload“** (`automaticInstallation`) bei Bedarf deaktivieren und die Einstellung speichern.
3. Im Modul **System → Extension** über **„Erweiterung hochladen“** die Datei `employee_directory.zip` auswählen und hochladen.
4. Die Erfolgsmeldung und den Eintrag **Employee Directory** (`employee_directory`, Version 1.0.0) in der Extension-Liste prüfen.
5. Die Extension über die Spalte **A/D** manuell aktivieren. Anschließend die Einrichtung und gegebenenfalls den Datenbank-/Schema-Abgleich prüfen.

**Beobachtung in dieser Testumgebung:** Mit `automaticInstallation = 1` scheiterte der ZIP-Upload sowohl bei `employee_directory` als auch bei der offiziellen Extension `container` mit der Meldung `Extension … is not available`; anschließend war `typo3conf/ext/` wieder leer. Nach Deaktivierung der automatischen Installation wurden beide ZIP-Dateien erfolgreich hochgeladen und in der Extension-Liste angezeigt. Die manuell aktivierte `employee_directory` lieferte wieder zwei bestehende Mitarbeiter-Cards im Frontend.

Auch die manuelle Installation per FTP wurde erfolgreich getestet. Der ZIP-Upload wurde ursprünglich mit Version 1.0.0 geprüft. **Neu:** Das Update einer bestehenden Classic-Mode-Installation von Version 1.0.1 auf **1.1.0 direkt über den TYPO3 Extension Manager / TER** verlief ohne Fehlermeldung. Vor dem Update wurden ein SQL-Export und eine lokale Sicherung des Webspaces erstellt. Dies belegt ein erfolgreiches Update, jedoch keine vollständige Neuinstallation der Version 1.1.0 aus dem TER.

## Aktualisierung auf Version 1.5.0

1. Dateien und Datenbank sichern.
2. Die Extension entsprechend dem Installationsverfahren des Projekts aktualisieren.
3. Unter **Admin Tools → Maintenance → Analyze Database Structure** die erforderlichen Schemaänderungen prüfen und durchführen. Dazu gehören Übersetzungsfelder, Indizes und das Feld für die individuelle Detailseite.
4. TYPO3-Caches leeren.
5. Bestehende Mitarbeiterdatensätze, Filter, Detailverknüpfungen und gegebenenfalls Sprachversionen prüfen.

Das Update von 1.4.0 auf die Entwicklungsfassung von 1.5.0 wurde unter TYPO3 14.3.12 mit Composer/DDEV erfolgreich getestet. Vor dem produktiven Einsatz empfiehlt sich ein Update in einer Testumgebung.

## Aktualisierung auf Version 1.4.0

Vor der Aktualisierung Dateien und Datenbank sichern und anschließend den TYPO3-Cache leeren. Für die neue Darstellungsoption sind keine Datenbankschemaänderungen erforderlich. Der Schalter ist standardmäßig deaktiviert; bestehende Abteilungsansichten bleiben dadurch unverändert.

## Aktualisierung auf Version 1.3.0

Vor dem Update Dateien und Datenbank sichern. Nach dem Update das Datenbankschema über die TYPO3-Wartungswerkzeuge oder `vendor/bin/typo3 extension:setup` (Composer) abgleichen und TYPO3- sowie PHP-Caches leeren. Die neuen Felder betreffen Abteilungsinformationen und den Zugriff auf Mitarbeiterdatensätze. Anschließend LIST und SHOW sowie die gewählte CSS-Variante prüfen.

## Aktualisierung auf Version 1.2.0

Nach der Aktualisierung von einer älteren Version auf **1.2.0**
muss der TYPO3- und PHP-Cache vollständig geleert werden:

**Admin Tools → Maintenance → Flush TYPO3 and PHP Cache**

Dadurch wird der Dependency-Injection-Container neu aufgebaut.
Andernfalls kann beim Bearbeiten eines Employee-Directory-Plugins
ein Fehler im Zusammenhang mit dem `DepartmentItemsProvider` auftreten.

Nach dem Leeren des Caches kann das Plugin wie gewohnt bearbeitet werden.

## Einrichtung in TYPO3

1. Extension installieren und aktivieren.
2. Das Site Set der Extension (`dirk-lehmann/employee-directory`) in die Set-Abhängigkeiten der betreffenden Website aufnehmen. Das Set bindet auch das CSS der Extension ein.
3. Eine Seite oder einen Sysfolder als Ablage für Mitarbeiter-, Abteilungs- und Funktionsdatensätze anlegen.
4. Zuerst Abteilungen und Funktionen erstellen, anschließend Mitarbeiterdatensätze anlegen und die Zuordnungen vornehmen.
5. Auf einer Frontend-Seite das kombinierte Plugin **Mitarbeiterverzeichnis** einfügen oder die eigenständigen Plugins **Mitarbeiterliste** und **Mitarbeiterdetail** auf getrennten Seiten verwenden.
6. In den Plugin-Einstellungen die Datensatzablage auswählen. Auch die zugeordneten Abteilungen und Funktionen müssen für die Repository-Abfragen erreichbar sein.
7. Bei getrennten LIST-/SHOW-Plugins in den **Site-Set-Einstellungen** unter der Kategorie für Seitenverknüpfungen **detailPageUid** (Seite mit dem eigenständigen Detail-Plugin) und **listPageUid** (Seite mit dem eigenständigen Listen-Plugin) konfigurieren. Beide Werte stehen standardmäßig auf `0` und müssen für die Navigation zwischen getrennten Seiten auf die jeweiligen Seiten-IDs gesetzt werden. Die Einstellungen befinden sich nicht in der FlexForm des Listen-Plugins.
8. Bei Bedarf Caches leeren und die Frontend-Ausgabe kontrollieren.

Das Site Set importiert `Configuration/TypoScript/setup.typoscript`. Im Hauptverzeichnis der Extension liegt keine Demo-`setup.typoscript` mehr.

### Plugin-Varianten

| Plugin | Aufgabe | Seitenverknüpfung |
| --- | --- | --- |
| **Employee directory** | Kombinierte filterbare Liste und Detailansicht | Die Detailansicht wird innerhalb des kombinierten Plugins verarbeitet. |
| **Employee list** | Eigenständige Mitarbeiterliste | **Page for employee profiles** (`detailPageUid`) auf die Seite mit **Employee detail** setzen. |
| **Employee detail** | Eigenständiges Mitarbeiterprofil | **Page for employee list** (`listPageUid`) auf die Seite mit **Employee list** setzen. |

Für die Navigation zwischen getrennten LIST-/SHOW-Seiten müssen **beide** Seiten-IDs unter **Sites → Settings → Employee Directory → Page linking** eingetragen werden. Im Neuinstallationstest führte die nicht konfigurierte Listen-Seiten-ID `0` dazu, dass der Link **„Übersicht“** die Aktion `EmployeeController->show` ohne das erforderliche Argument `employee` aufrief. Nach Eintragen der korrekten Listen-Seiten-ID funktionierte die Rücknavigation. Die korrekte Konfiguration ist damit erforderlich; der Fall einer fehlenden ID wird bislang nicht elegant abgefangen.

### Anzeige- und Filtereinstellungen

Die folgenden Einstellungen wurden in den beschriebenen Testumgebungen überprüft. Die Abteilungsgruppierung wurde auf Mittwald (TYPO3 14.3.6) und as-sura.de (TYPO3 14.3.7) getestet; die neue Sortierfunktion der Version 1.2.0 wurde auf Mittwald geprüft:

* **Sites → Settings → Employee Directory → Filter:** Namenssuche, Funktionsfilter, Abteilungsfilter und A–Z-Filter einzeln ein-/ausblenden. Sind alle drei Formularfilter ausgeschaltet, verschwinden auch die Schaltflächen zum Anwenden und Zurücksetzen; der A–Z-Filter ist unabhängig davon.
* **Sites → Settings → Employee Directory → Appearance:** Zwischen **Standalone CSS** und **Bootstrap CSS** wechseln. Im Test wurde jeweils nur das ausgewählte Stylesheet geladen.
* **Sites → Settings → Employee Directory:** Frontend-Beschriftungen optional überschreiben. Leere Überschreibungen verwenden wieder die übersetzten Standardbeschriftungen.
* **Inhaltselement → Plugin → Darstellung (ab Version 1.1.0):** Unter **Darstellung der Mitarbeiterliste** zwischen **Standardansicht** und **Nach Abteilungen gruppiert** wählen. Die Standardansicht bleibt unverändert. Im Gruppierungsmodus erscheinen Abteilungsüberschriften über den zugehörigen Cards. Der A–Z-Filter bezieht sich weiterhin auf den **Nachnamen**, nicht auf die Abteilung. Der eigene Reiter **Darstellung** wurde in TYPO3 14.3.6 und 14.3.7 im Backend geprüft.
* **Inhaltselement → Plugin → Darstellung (neu in 1.2.0):** Bei Auswahl von **Nach Abteilungen gruppiert** lassen sich unter **Reihenfolge der Abteilungen** Abteilungen aus der gewählten Datensatzablage auswählen und in eine gewünschte Reihenfolge bringen. Ausgewählte Abteilungen erscheinen zuerst, nicht ausgewählte anschließend alphabetisch. Gruppen ohne sichtbare Mitarbeiter werden nicht ausgegeben; Mitarbeiter ohne Abteilung stehen in der letzten Gruppe. Bleibt die individuelle Reihenfolge leer, werden die Abteilungen alphabetisch sortiert. Die Einstellung betrifft ausschließlich LIST, nicht SHOW.
* **Inhaltselement → Plugin → Darstellung (neu in 1.4.0):** Bei **Nach Abteilungen gruppiert** erscheint der Schalter **Abteilungsüberschriften ausblenden**. Ist er aktiviert, entfallen die Überschriften, Beschreibungen und Links der Abteilungen. Alle Mitarbeiterkarten bilden ein durchgehendes Raster; die unter **Reihenfolge der Abteilungen** festgelegte Sortierung bleibt bestehen. Standardmäßig ist der Schalter deaktiviert. Die Einstellung betrifft ausschließlich LIST, nicht SHOW.
* **Inhaltselement → Plugin → Card-Inhalte:** Funktion, Abteilung, Telefon, E-Mail, Standort, Raum und Sprechzeiten einzeln ein-/ausblenden.
* **Inhaltselement → Plugin → Bilder:** Mitarbeiterfotos und Platzhalter bei fehlendem Foto ein-/ausblenden. Bei deaktivierter Fotoanzeige wird auch kein Platzhalter angezeigt.

Die getesteten Schalter für Karteninhalte und Bilder betreffen **nur die LIST-Darstellung**, nicht die Felder in der **SHOW-Detailansicht**. Der Ausgangspunkt für die Datensatzablage muss wie oben beschrieben im Listen-Plugin eingerichtet sein.

### Abteilungsinformationen (ab Version 1.3.0)

Im Abteilungsdatensatz kann optional eine Beschreibung hinterlegt und als Unterzeile oder Absatz dargestellt werden. Ein optionaler Link führt zu weiterführenden Informationen. Beschreibung und Link erscheinen in der nach Abteilungen gruppierten LIST-Ansicht oberhalb der zugehörigen Cards; die ungegliederte Liste bleibt davon unberührt. Der Link verwendet ein Pfeilsymbol mit sichtbarem Tastaturfokus.

## Sprechende URLs (Route Enhancer)

TYPO3 erzeugt ohne passende Routing-Konfiguration für Detailansichten gegebenenfalls URLs mit Extbase-Query-Parametern. Für lesbare Mitarbeiter-URLs kann in der **Site-Konfiguration der jeweiligen Website** (`config/sites/<site-identifier>/config.yaml`, je nach Projektstruktur) ein Route Enhancer eingerichtet werden. **Die Extension installiert diese Konfiguration nicht automatisch.**

Das folgende vollständige Beispiel enthält zwei Varianten: einen Route Enhancer für das kombinierte Plugin auf Seite **3** und einen zweiten für das eigenständige Detail-Plugin auf Seite **5**. **Diese Seiten-IDs sind Beispiele und müssen an die eigene Installation angepasst werden.** Wer nur das kombinierte Plugin verwendet, benötigt nur den ersten Enhancer.

```
routeEnhancers:
  EmployeeDirectory:
    type: Extbase
    extension: EmployeeDirectory
    plugin: EmployeeList
    limitToPages:
      - 3  # REPLACE: page UID containing the combined plugin
    routes:
      -
        routePath: '/{employee}'
        _controller: 'Employee::show'
        _arguments:
          employee: employee
    defaultController: 'Employee::list'
    aspects:
      employee:
        type: PersistedAliasMapper
        tableName: tx_employeedirectory_domain_model_employee
        routeFieldName: slug

  EmployeeDirectoryDetail:
    type: Extbase
    extension: EmployeeDirectory
    plugin: EmployeeDetail
    limitToPages:
      - 5  # REPLACE: page UID containing the standalone detail plugin
    routes:
      -
        routePath: '/{employee}'
        _controller: 'Employee::show'
        _arguments:
          employee: employee
    aspects:
      employee:
        type: PersistedAliasMapper
        tableName: tx_employeedirectory_domain_model_employee
        routeFieldName: slug
```

**Wichtige Hinweise:**

* `limitToPages` begrenzt jeden Enhancer auf die tatsächlich zugehörige Plugin-Seite. Ohne diese Begrenzung können sich die beiden Enhancer gegenseitig beeinflussen; im Praxistest führte das bei der getrennten Detailseite zu einer fehlenden `employee`-Action-Argument-Zuordnung.
* `routeFieldName: slug` verweist auf das Slug-Feld des Mitarbeiterdatensatzes. Das Feld muss für den jeweiligen Datensatz korrekt befüllt sein.
* Für getrennte LIST-/SHOW-Plugins müssen zusätzlich `detailPageUid` und `listPageUid` in den **Site-Set-Einstellungen** auf die jeweiligen Seiten zeigen.
* **Mehrere TYPO3-Sites:** In unserem Test konnten Mitarbeiter aus einer Datensatzablage unterhalb einer anderen Site über den konfigurierten Extbase-Ausgangspunkt gelistet werden, während die Slug-Auflösung des `PersistedAliasMapper` zu 404 führte. Ein Mitarbeiter in einer Datensatzablage innerhalb des Demo-Site-Baums ließ sich dagegen per Slug aufrufen. Dies ist eine Beobachtung aus unserer Installation, kein allgemeiner Nachweis über sämtliche TYPO3-Konfigurationen. Prüfe bei 404 daher auch die Site-Zugehörigkeit und den Speicherort der Datensätze.
* Jede TYPO3-Site benötigt ihre eigene passende Site-Konfiguration und die richtigen `limitToPages`-Werte. Nach Änderungen gegebenenfalls TYPO3-Caches leeren.

## Bedienung

Besucher können Mitarbeiter nach Nachnamen suchen sowie nach Funktion, Abteilung und Anfangsbuchstaben des Nachnamens filtern. Sofern verfügbar, führt der Button „Mehr erfahren“ zur Detailansicht oder zu einer individuell verknüpften TYPO3-Seite. In der regulären SHOW-Detailansicht führt der Button **„Übersicht“** zurück zur ungefilterten Mitarbeiterliste. Die Rückkehr unter Beibehaltung der Filter ist für eine spätere Version vorgesehen.

Mit dem Schalter **„Datensatz verbergen“** lässt sich die Anzeige eines Mitarbeiters im Frontend unterbinden. In einem früheren Test wurden die getrennten LIST- und SHOW-Plugins mit neu angelegten Datensätzen in einer frischen TYPO3-14.3.10-Composer-Installation erfolgreich geprüft. Die aktuellen Testergebnisse zu Version 1.5.0 sind weiter unten zusammengefasst.

Der **„Mehr erfahren“**-Button führt vorrangig zur individuellen TYPO3-Detailseite, sofern im Mitarbeiterdatensatz eine solche Seite verknüpft ist. Dafür ist keine Beschreibung im Mitarbeiterdatensatz erforderlich. Ist die verknüpfte Seite nicht verfügbar, ist der Button nicht nutzbar; es erfolgt kein automatischer Rückfall auf die SHOW-Detailansicht. Eine ausgeblendete Zielseite wurde in Version 1.5.0 getestet; gelöschte Zielseiten sind noch gesondert zu prüfen. Ist keine individuelle Detailseite hinterlegt, erscheint der Button bei vorhandener Beschreibung und führt zur regulären SHOW-Detailansicht. Bei getrennten LIST-/SHOW-Plugins verwendet diese die konfigurierte Detailseite; über den Button **„Übersicht“** gelangt man zurück zur konfigurierten Listenseite.

### Sichtbarkeit und Zugriff auf Mitarbeiterdatensätze (ab Version 1.3.0)

Im Reiter **Zugriff** können zusätzlich zum Verbergen eines Datensatzes der Veröffentlichungsbeginn, das Veröffentlichungsende und Frontend-Benutzergruppen eingestellt werden. Die Einschränkungen gelten für LIST und SHOW. Im Test wurden nicht zugängliche Mitarbeiter nicht gelistet; direkte Detailaufrufe lieferten einen 404-Fehler.

Die Auswahl der Frontend-Benutzergruppen war in der Testinstallation erst sichtbar, nachdem mindestens eine Frontend-Benutzergruppe angelegt worden war. Dieses Verhalten wurde auch bei einem TYPO3-Core-Inhaltselement beobachtet.

### Individuelle Detailseiten (ab Version 1.5.0)

Im Reiter **Detailansicht** des Mitarbeiterdatensatzes kann optional eine individuelle TYPO3-Seite ausgewählt werden. Redakteure können so ein eigenes Mitarbeiterprofil mit regulären TYPO3-Inhaltselementen gestalten, anstatt die standardmäßige SHOW-Ansicht zu verwenden.

* Bei einer gültigen individuellen Seitenverknüpfung führt **„Mehr erfahren“** zu dieser Seite, auch ohne Beschreibung im Mitarbeiterdatensatz.
* Ohne individuelle Seitenverknüpfung wird bei vorhandener Beschreibung die reguläre SHOW-Ansicht verwendet.
* Eine ausgeblendete individuelle Detailseite führt nicht automatisch zur regulären SHOW-Ansicht.

Inhalte und Rücknavigation zum Mitarbeiterverzeichnis werden auf der individuellen Seite selbst eingerichtet.

## Sprachen und mehrsprachige Datensätze

Oberflächenübersetzungen sind auf Deutsch, Englisch und Russisch verfügbar. Zusätzlich ist eine plattdeutsche Frontend-Übersetzung enthalten. Oberflächenbeschriftungen und Datensatzübersetzungen werden getrennt gepflegt.

### Einrichtung eines mehrsprachigen Mitarbeiterverzeichnisses

1. Die benötigten Sprachen und das gewünschte Fallback-Verhalten in der TYPO3-Site-Konfiguration einrichten.
2. Die Seite mit dem Mitarbeiterverzeichnis und bei getrennten Plugins auch die Seite mit der regulären SHOW-Ansicht übersetzen. Sicherstellen, dass die übersetzten Seiten und Plugin-Inhaltselemente aktiviert sind.
3. Den Ordner für die Datensatzablage bei Bedarf für den TYPO3-Backend-Workflow übersetzen.
4. Mitarbeiter-, Abteilungs- und Funktionsdatensätze mit den TYPO3-Übersetzungswerkzeugen übersetzen und die Übersetzungen aktivieren.
5. Die Zuordnungen der Mitarbeiter zu den ursprünglichen Abteilungs- und Funktionsdatensätzen beibehalten. TYPO3 löst deren Übersetzungen im Frontend auf.
6. Liste, Filteroptionen, Detailansichten und Navigation in jeder Sprache überprüfen.

Bei einem entsprechend konfigurierten Fallback auf die Standardsprache können nicht übersetzte Datensätze weiterhin in ihrer ursprünglichen Sprache erscheinen, während die Oberflächenbeschriftungen der aktuellen Frontend-Sprache folgen. Die deutsch-englische Übersetzung und der Rückfall auf deutsche Datensätze wurden in der Testinstallation von Version 1.5.0 geprüft.

### Sprachabhängige Detailseiten

Die individuelle Detailseite lässt sich in jeder Übersetzung eines Mitarbeiterdatensatzes separat konfigurieren. Es ist nicht erforderlich, für jede Sprache eine eigene individuelle Seite anzulegen.

| Sprache des Mitarbeiters | Individuelle Detailseite | Ergebnis |
| --- | --- | --- |
| Deutsch | Verknüpft | Individuelle TYPO3-Seite |
| Englisch | Nicht hinterlegt | Reguläre SHOW-Ansicht (bei vorhandener Beschreibung) |

Auch die umgekehrte Konfiguration ist möglich und wurde erfolgreich getestet: reguläre deutsche SHOW-Ansicht und individuelle englische Detailseite. Bei individuellen Seiten die entsprechenden Seitenübersetzungen einrichten und aktivieren sowie die Verknüpfungen im Frontend überprüfen.

## Bekannte Einschränkungen

* Der A–Z-Filter bezieht sich auf Nachnamen. Die Suche nach Umlauten kann von der Datenbank-Kollation abhängen.
* Eine Seitennavigation (Pagination) für umfangreiche Verzeichnisse ist noch nicht vorhanden.
* Mehrere unabhängig filterbare Plugin-Instanzen auf derselben Seite sind noch nicht getestet.
* Ein Route Enhancer für sprechende URLs wird nicht automatisch mitgeliefert; ein vollständiges Konfigurationsbeispiel steht oben.
* Die Rücknavigation zur Liste erhält gesetzte Filter noch nicht.
* Weitere Grenzfälle bei Direktlinks, gelöschten Datensätzen, fehlenden Zielseiten, mehreren Plugin-Instanzen und Caching sind noch zu prüfen. Zeitgesteuerte Sichtbarkeit und ausgewählte Zugriffsbeschränkungen wurden wie unten beschrieben getestet.
* Eine fehlende Listen-Seiten-ID kann beim Rücklink der eigenständigen Detailansicht eine Frontend-Exception auslösen. Deshalb beide Seiten-IDs konfigurieren.
* Der ZIP-Upload und die manuelle Aktivierung im Classic Mode wurden unter TYPO3 14.3.7 erfolgreich getestet (Version 1.0.0). Ein späteres **TER-Update von 1.0.1 auf 1.1.0** gelang in derselben TYPO3-Version ohne Fehler; eine vollständige Erstinstallation der 1.1.0 mit allen Funktionstests steht noch aus.

## Fehlerbehebung

| Problem | Prüfen |
| --- | --- |
| Nach Update auf 1.2.0: `DepartmentItemsProvider::__construct()` / `Too few arguments` beim Bearbeiten des Plugins | Unter **Admin Tools → Maintenance → Flush TYPO3 and PHP Cache** den TYPO3- und PHP-Cache vollständig leeren, damit der Dependency-Injection-Container neu aufgebaut wird. So wurde der Fehler auf as-sura.de (TYPO3 14.3.7) behoben. |
| ZIP-Upload meldet `Extension employee_directory is not available` | In der getesteten TYPO3-14.3.7-Classic-Installation half es, unter Extension Configuration → extensionmanager `automaticInstallation` zu deaktivieren, die ZIP-Datei erneut hochzuladen und die Extension anschließend manuell zu aktivieren. Kein allgemeiner Nachweis für andere Installationen. |
| Slug-URL führt zu 404 | `limitToPages`, Slug-Feld, Site-Konfiguration und Site-Zugehörigkeit der Datensätze kontrollieren. |
| Keine Mitarbeiter sichtbar | Datensatzablage im Plugin, Sichtbarkeit der Datensätze und Speicherort. |
| Abteilung oder Funktion fehlt im Filter | Existenz, Erreichbarkeit und Zuordnung zu sichtbaren Mitarbeitern. |
| Darstellung ohne CSS | Site-Set-Abhängigkeiten und gewählte CSS-Variante prüfen. Bei Bootstrap muss das Framework separat eingebunden sein. In einer Test-Site verhinderten die Optionen „Löschen“ für Constants und Setup im zusätzlichen TypoScript-Datensatz die Einbindung des Extension-CSS; nach Deaktivierung beider Optionen war das Stylesheet wieder vorhanden. |
| Frontend-Benutzergruppen fehlen im Reiter Zugriff | Prüfen, ob mindestens eine Frontend-Benutzergruppe existiert. |
| Oberflächenbeschriftungen sind übersetzt, Mitarbeiterdaten erscheinen jedoch in der Standardsprache | Prüfen, ob die übersetzten LIST- und SHOW-Seiten sowie deren Plugin-Inhaltselemente aktiviert sind, ob die Datensatzübersetzungen vorhanden und aktiviert sind und ob die Fallback-Einstellungen der Site stimmen. |
| Bilder fehlen | Dateireferenzen, Zugriffsrechte und TYPO3-Bildverarbeitung. |
| Richtext wird unerwartet dargestellt | Rich-Text-Editor und wirksame TypoScript-Konfiguration. |
| Filter gehen beim Wechsel zurück zur Übersicht verloren | Bekannte Einschränkung; Verbesserung für eine spätere Version geplant. |
| Rücklink der eigenständigen Detailansicht erzeugt `RequiredArgumentMissingException` | **Sites → Settings → Employee Directory → Page linking → Page for employee list** prüfen und die tatsächliche Seiten-ID der eigenständigen Liste eintragen. Der Standardwert `0` ist für diese Konstellation ungeeignet. |

## Teststand und Versionshistorie

### Version 1.5.1 – Release-Prüfung (04.12.2026)

Die Cache-Korrekturen wurden in drei bestehenden produktiven
TYPO3-Installationen bei zwei unterschiedlichen Hosting-Anbietern
mit unterschiedlichen TYPO3-Versionsständen geprüft.

| Hosting | TYPO3 | PHP | Installationsart | Sprachkonfiguration | Bestanden |
| --- | --- | --- | --- | --- | ---: |
| Mittwald | 14.3.6 | 8.5 | Composer | Mehrsprachig | 18/18 |
| ALL-INKL | 14.3.12 | 8.5 | Classic Mode | Einsprachig | 14/14 |
| ALL-INKL | 14.3.7 | 8.5 | Classic Mode | Mehrsprachig | 16/16 |
| **Gesamt** | | | | | **48/48** |

Die Prüfungen umfassten:

- Änderungen bestehender Funktionen und Abteilungen
- Änderungen bestehender Mitarbeiterdatensätze
- Änderungen bestehender Übersetzungen
- Erstmaliges Anlegen von Übersetzungen
- Anlegen neuer Mitarbeiter
- Deaktivieren und erneutes Aktivieren von Mitarbeitern
- Automatische Cache-Invalidierung in LIST, Filter und SHOW

Die Frontend-Prüfungen wurden mit Firefox im privaten Modus und Microsoft Edge durchgeführt.

Innerhalb der geprüften Szenarien wurden keine Regressionen festgestellt.

**Prüfumfang:** Die Ergebnisse beziehen sich auf den Entwicklungsstand von Version 1.5.1. Die zeitgesteuerte Sichtbarkeit mittels starttime und endtime wurde in dieser Testreihe nicht erneut geprüft. Die entsprechende
Implementierung blieb unverändert. Eine Neuinstallation des final veröffentlichten Pakets wurde noch nicht geprüft.

### Version 1.5.0 – Release-Prüfung (01.–02.12.2026)

**Testumgebung:** TYPO3 14.3.12, PHP 8.4.24, Composer/DDEV. Eine bestehende Installation der Version 1.4.0 wurde auf die Entwicklungsfassung von 1.5.0 aktualisiert. Die erforderlichen Datenbankschemaänderungen wurden durchgeführt. Der abschließend geprüfte Code-Stand war `c9fb52c`.

| Prüfung | Ergebnis |
| --- | --- |
| Composer-Update von 1.4.0 und Datenbankschema-Abgleich | Bestanden |
| Bestehende Mitarbeiterliste, Suche und kombinierte Filter | Bestanden |
| Individuelle Detailseite zuweisen und Zuordnung entfernen | Bestanden |
| Ausgeblendete individuelle Detailseite | Bestanden: Button nicht nutzbar, kein automatischer SHOW-Fallback |
| Zukünftiger Veröffentlichungsbeginn und abgelaufenes Veröffentlichungsende | Bestanden |
| Automatische Änderung der Sichtbarkeit zum Veröffentlichungsbeginn und -ende ohne manuelles Cache-Leeren | Bestanden |
| Direkter regulärer Detailaufruf eines abgelaufenen Mitarbeiterdatensatzes | Bestanden: HTTP 404 |
| Deutsch-englische Datensatzübersetzung und übersetzte Filteroptionen | Bestanden |
| Englische Filterkombinationen aus Abteilung, Funktion, Name und A–Z | Bestanden |
| Englische SHOW-Ansicht, übersetzte Beschreibung und Rücknavigation | Bestanden |
| Rückfall auf die Standardsprache in LIST und SHOW | Bestanden |
| Individuelle englische Detailseite und sprachabhängige Wahl der Detailansicht | Bestanden |
| XLIFF-Syntaxprüfung und korrigierte Backend-Reiterbeschriftungen nach Composer-Update | Bestanden |

Composer meldete bei den geprüften Aktualisierungen keine Sicherheitshinweise zu bekannten Schwachstellen. Die abschließende XLIFF-Korrektur wurde über Composer installiert; die betroffenen Backend-Beschriftungen wurden erneut kontrolliert.

**Prüfumfang:** Die Ergebnisse beziehen sich auf die Entwicklungsfassung, nicht auf eine Neuinstallation des veröffentlichten Pakets 1.5.0. Das Classic-Mode-Update auf 1.5.0, sämtliche Sprach- und Zugriffskombinationen, weitere Routing- und Cache-Grenzfälle sowie eine Neuinstallation des final getaggten Pakets sind noch nicht geprüft. Die Wiederherstellung der Sicherungen wurde nicht getestet.

### Frühere Versionen

| Version | Geprüfte Funktionen und Installationshistorie |
| --- | --- |
| 1.0.x | Neuinstallation mit Composer/DDEV unter TYPO3 14.3.10; LIST/SHOW, Filter, Bilder, Platzhalter, Site Set und CSS-Einstellungen. ZIP-Upload und manuelle Aktivierung von 1.0.0 im Classic Mode unter TYPO3 14.3.7. |
| 1.1.0 | Abteilungsgruppierung, ausgewählte kombinierte Filter, Bootstrap-Layout, leere Suchergebnisse und Mitarbeiter ohne Abteilung. Composer-Staging unter TYPO3 14.3.6 und TER-Update von 1.0.1 unter TYPO3 14.3.7. |
| 1.2.0 | Individuelle Abteilungsreihenfolge, deutsche und englische Backend-Beschriftungen, Button-Ausrichtung im Standalone-Modus; Veröffentlichung im TER. Beim Classic-Mode-Update wurde ein Dependency-Injection-Fehler durch vollständiges Leeren der TYPO3- und PHP-Caches behoben. |
| 1.3.0 | Abteilungsbeschreibungen und Links, Desktop- und schmale Darstellung in beiden CSS-Modi, zeitgesteuerte Sichtbarkeit und ausgewählte Zugriffsfälle mit Frontend-Benutzergruppen unter TYPO3 14.3.6 (Composer-Staging). |
| 1.4.0 | Durchgehendes Kartenraster ohne Abteilungsüberschriften, Erhalt der Abteilungsreihenfolge, Wiederherstellung der Gruppierung und Darstellungsprüfungen in Standalone und Bootstrap unter TYPO3 14.3.6 (Composer-Staging). |

Die früheren Tests wurden mit den jeweils angegebenen Versionen und Umgebungen durchgeführt. Sie stellen keinen vollständigen Regressionstest der Version 1.5.0 dar.

## Ausblick und Roadmap

Die Employee Directory wird schrittweise weiterentwickelt. Im Mittelpunkt stehen eine einfache Bedienung, eine übersichtliche Konfiguration und ein bewusst begrenzter Funktionsumfang. **Die folgenden Punkte sind Ideen beziehungsweise Entwicklungsabsichten, keine zugesagten Funktionen oder Veröffentlichungstermine.** Sie gehören **nicht zum aktuellen Funktionsumfang**.

* **Facettierte Filterung:** Die verfügbaren Filteroptionen sollen sich an bereits gewählte Suchkriterien anpassen, ohne aktive Auswahlen unzugänglich zu machen.
* **Alternative Card-Layouts:** Zusätzlich zur bisherigen Card-Darstellung ist ein kompakteres Layout mit reduzierten Profilinformationen denkbar.
* **Unabhängig wählbare Gruppierung:** Gruppierung (beispielsweise keine, nach Abteilung oder alphabetisch nach Nachnamen) und Card-Layout sollen perspektivisch getrennt konfigurierbar sein.
* **Verbesserte Rücknavigation:** Such- und Filtereinstellungen beim Wechsel von der Detailansicht zurück zur Liste beibehalten.
* **Pagination:** Seitennavigation für größere Mitarbeiterverzeichnisse.
* **Optionale Adress- und Kartenanzeige:** Ein Adressfeld mit möglicher Kartenintegration auf der Mitarbeiterdetailseite; technische und datenschutzrechtliche Fragen sind noch zu klären.
* **CSV-Import:** Import von Mitarbeiterdaten, beispielsweise aus Excel, als **separate, optional installierbare Extension**, damit die Haupt-Extension übersichtlich bleibt.

Reihenfolge, Umfang und Umsetzung können sich im Laufe der Entwicklung ändern. Eine Zuordnung dieser Ideen zu bestimmten Versionsnummern ist derzeit nicht vorgesehen.

## Screenshots

### Mitarbeiterverzeichnis (LIST)

[![Mitarbeiterverzeichnis mit Suchfiltern und Mitarbeiterkarten](Documentation/Images/employee-list.png)](Documentation/Images/employee-list.png)

### Mitarbeiterprofil (SHOW)

[![Mitarbeiterprofil mit Kontaktdaten und Beschreibung](Documentation/Images/employee-detail.png)](Documentation/Images/employee-detail.png)

## Lizenz

Diese Extension ist unter der GNU General Public License, Version 2 oder einer späteren Version (GPL-2.0-or-later) lizenziert.

Die Lizenz ist in der [`composer.json`](composer.json) angegeben. Den vollständigen Lizenztext findest du in der Datei [LICENSE](LICENSE).