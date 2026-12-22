# Mitarbeiterverzeichnis für TYPO3

[English](README.md) | [Deutsch](README.de.md)

Eine TYPO3-Extension zur Verwaltung von Mitarbeiterprofilen und zur Darstellung eines durchsuchbaren und filterbaren Mitarbeiterverzeichnisses.

> **Projektstand:** Version **1.6.0** erweitert die reguläre Mitarbeiterdetailansicht um individuell zugewiesene TYPO3-Inhaltselemente mit optionalem Rückfall auf die Mitarbeiterbeschreibung.
>
> Dynamische Seitentitel sowie mitarbeiterbezogene Canonical- und Hreflang-Tags verbessern die Suchmaschinenoptimierung der Mitarbeiterprofile. TYPO3 CMS SEO bleibt optional.

## Funktionen

* Mitarbeiterprofile mit Anrede/Titel, Vor- und Nachnamen, Foto, Kontaktdaten, Raum, Standort, Sprechzeiten und Rich-Text-Beschreibung.
* Eigene Datensätze für Abteilungen und Funktionen.
* Drei Plugin-Varianten: kombiniertes Mitarbeiterverzeichnis (LIST + SHOW), eigenständige Mitarbeiterliste (LIST) und eigenständige Detailansicht (SHOW).
* Optionale individuelle TYPO3-Detailseiten, separat konfigurierbar für jede Mitarbeiterübersetzung.
* Einbindung regulärer TYPO3-Inhaltselemente in die SHOW-Ansicht über eine individuell zugewiesene Inhaltsseite.
* Optionaler Rückfall auf die Mitarbeiterbeschreibung, wenn keine Seiteninhalte zur Verfügung stehen.
* Dynamische Seitentitel für Mitarbeiterprofile.
* Mitarbeiterbezogene Canonical- und sprachabhängige Hreflang-Tags bei installiertem TYPO3 CMS SEO.
* Nachnamenssuche unabhängig von Groß-/Kleinschreibung und diakritischen Zeichen, einschließlich gängiger alternativer Schreibweisen.
* Abteilungs- und Funktionsfilter mit Optionen, die verfügbaren Mitarbeitern zugeordnet sind.
* Sprachabhängige alphabetische Navigation mit dynamischer Erweiterung um zusätzliche Anfangszeichen.
* Sprachgerechte Sortierung von Mitarbeitern, Abteilungen und Funktionen.
* Standard-Kartenraster oder Gruppierung nach Abteilungen mit optionaler individueller Abteilungsreihenfolge, Abteilungsbeschreibungen und Links sowie einem durchgehenden Raster ohne Abteilungsüberschriften.
* Übersetzbare Mitarbeiterdatensätze einschließlich Vor- und Nachnamen sowie übersetzbare Abteilungen und Funktionen.
* Zeitgesteuerte Veröffentlichung und Zugriffsbeschränkungen über Frontend-Benutzergruppen.
* Konfigurierbare Filter, Karteninhalte, Fotos, Platzhalter und Frontend-Beschriftungen.
* Integration über ein TYPO3 Site Set mit Standalone- oder Bootstrap-orientiertem CSS.
* Zwölf unterstützte Sprachen: Deutsch, Englisch, Russisch, Plattdeutsch, Französisch, Niederländisch, Italienisch, Spanisch, Dänisch, Polnisch, Schwedisch und Tschechisch.

### Neu in Version 1.6.0

Version 1.6.0 erweitert die Gestaltungsmöglichkeiten der Mitarbeiterdetailansicht und verbessert die Suchmaschinenoptimierung mehrsprachiger Mitarbeiterprofile.

* Einbindung regulärer TYPO3-Inhaltselemente aus einer individuell zugewiesenen Inhaltsseite in die SHOW-Ansicht.
* Optionaler Rückfall auf die Mitarbeiterbeschreibung, wenn keine Seiteninhalte verfügbar sind.
* Angepasste Anzeigelogik des Buttons „Mehr erfahren“ unter Berücksichtigung der gewählten Detailansicht.
* Berücksichtigung der Sprachkonfiguration, Sichtbarkeit und Zugriffsberechtigungen eingebundener Inhalte.
* Automatische Cache-Invalidierung bei Änderungen eingebundener Seiteninhalte.
* Dynamische Seitentitel mit Vor- und Nachnamen des Mitarbeiters in der jeweiligen Sprachversion.
* Mitarbeiterbezogene Canonical-Tags für die reguläre Detailansicht.
* Hreflang-Tags für tatsächlich verfügbare, zugängliche Mitarbeiterübersetzungen.
* Übersetzung der neuen Backend-Felder und ihrer Erläuterungen in allen elf unterstützten Backend-Sprachen.

Canonical- und Hreflang-Tags setzen die optionale System-Extension TYPO3 CMS SEO voraus. Die übrigen Funktionen einschließlich der dynamischen Seitentitel stehen auch ohne diese Extension zur Verfügung.

Die bisherige Darstellung der Mitarbeiterprofile bleibt erhalten. Die Einbindung von Seiteninhalten ist optional und standardmäßig deaktiviert. Bei einem Update ist ein Datenbankschema-Abgleich erforderlich.

### Frühere Versionen

Die Änderungen früherer Versionen sind im [CHANGELOG](CHANGELOG.md) dokumentiert. Die Aktualisierungshinweise einschließlich des Upgrade Wizards für die Abteilungsreihenfolge stehen weiterhin in dieser Dokumentation.

## Vorschau

[![Vorschau des Mitarbeiterverzeichnisses mit Suchfiltern und Mitarbeiterkarten](Documentation/Images/employee-preview.png)](Documentation/Images/employee-preview.png)

## Systemvoraussetzungen

* TYPO3 **ab 14.3 und unterhalb von 15.0** (entsprechend den Composer-Versionsbedingungen).
* Eine zur TYPO3-Installation passende PHP- und Datenbankversion.
* PHP-Erweiterung Intl (`ext-intl`) für sprachgerechte Sortierung und Unicode-Normalisierung. Sie gehört bereits zu den Anforderungen des TYPO3 Core.
* TYPO3 Core, Extbase und Fluid (`typo3/cms-core`, `typo3/cms-extbase`, `typo3/cms-fluid`).
* Eine eingerichtete TYPO3-Website mit Site-Konfiguration, Dateispeicher und funktionierender Bildverarbeitung.
* Für die Einbindung von Seiteninhalten eine funktionsfähige TypoScript-Konfiguration für die Ausgabe der TYPO3-Inhaltselemente; hierfür empfiehlt sich beispielsweise Fluid Styled Content.
* Optional: TYPO3 CMS SEO (`typo3/cms-seo`) für Canonical- und Hreflang-Tags. Die Extension ist keine Pflichtabhängigkeit.

## Installation

### Installation mit Composer

Der Composer-Paketname lautet `dirk-lehmann/employee-directory`, der TYPO3-Extension-Key `employee_directory`.

Für eine reguläre Installation der neuesten kompatiblen stabilen Version im Hauptverzeichnis des TYPO3-Projekts ausführen:

```bash
composer require dirk-lehmann/employee-directory
vendor/bin/typo3 extension:setup --extension=employee_directory
```

Unter DDEV lauten die entsprechenden Befehle:

```bash
ddev composer require dirk-lehmann/employee-directory
ddev exec vendor/bin/typo3 extension:setup --extension=employee_directory
```

Das Extension-Setup führt die erforderlichen Datenbankänderungen durch. Das Hinzufügen des Composer-Pakets allein garantiert nicht, dass die Tabellen und Felder angelegt sind. Anschließend die Website wie unter [Einrichtung in TYPO3](#einrichtung-in-typo3) beschrieben konfigurieren.

### Installation ohne Composer (Classic Mode)

1. Employee Directory im TYPO3 Extension Manager aus dem TYPO3 Extension Repository (TER) installieren oder das Extension-ZIP hochladen.
2. Prüfen, ob die Extension unter dem Key `employee_directory` vorhanden und aktiviert ist; bei Bedarf manuell aktivieren.
3. Über die TYPO3-Wartungswerkzeuge das Datenbankschema prüfen und die erforderlichen Änderungen durchführen.
4. TYPO3- und PHP-Caches leeren und die Website einrichten.

Beim manuellen ZIP-Upload müssen `composer.json`, `Classes/`, `Configuration/`, `Resources/`, `ext_emconf.php` und die weiteren Extension-Dateien direkt auf der obersten Archivebene liegen, nicht innerhalb eines zusätzlichen Verzeichnisses `employee_directory/`. Auch eine manuelle Installation per FTP in das Extension-Verzeichnis der Classic-Installation ist möglich. Hinweise zu Problemen beim ZIP-Upload stehen unter [Fehlerbehebung](#fehlerbehebung).

### Installation einer Entwicklungsversion

Für Entwicklungs- und Testumgebungen kann die Extension direkt aus dem öffentlichen GitHub-Repository installiert werden:

```bash
composer config repositories.employee-directory vcs https://github.com/dirklehmann68/employee-directory
composer require "dirk-lehmann/employee-directory:dev-main"
```

Alternativ kann ein lokaler Quellcode-Checkout als Path-Repository in der `composer.json` des **TYPO3-Hauptprojekts** eingetragen werden (Pfad an die eigene Umgebung anpassen):

```json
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

```bash
composer require "dirk-lehmann/employee-directory:@dev"
```

Unter DDEV den Composer-Befehlen `ddev` voranstellen. Auch bei Entwicklungsinstallationen anschließend das Extension-/Datenbank-Setup durchführen. Für produktive Installationen wird eine veröffentlichte stabile Version empfohlen.

## Aktualisierung auf Version 1.6.0

1. Extension-Dateien und Datenbank sichern.
2. Die Extension entsprechend dem Installationsverfahren des Projekts aktualisieren.
3. Das Datenbankschema abgleichen.
4. TYPO3- und PHP-Caches leeren.
5. Bestehende Mitarbeiterprofile, LIST- und SHOW-Plugins, Seitenverknüpfungen und Sprachversionen überprüfen.

Version 1.6.0 ergänzt die Tabelle `tx_employeedirectory_domain_model_employee` um folgende Felder:

| Feld | Bedeutung |
| --- | --- |
| `use_page_content` | Seiteninhalte anstelle der Mitarbeiterbeschreibung verwenden. |
| `content_page` | UID der ausgewählten Inhaltsseite. |
| `content_fallback` | Mitarbeiterbeschreibung als Rückfall verwenden, wenn keine Seiteninhalte verfügbar sind. |

In Composer-Installationen kann das Schema über folgenden Befehl abgeglichen werden:

```bash
vendor/bin/typo3 extension:setup --extension=employee_directory
```

Unter DDEV `ddev exec` voranstellen. Alternativ können die erforderlichen Änderungen in den TYPO3-Wartungswerkzeugen unter **Admin Tools → Maintenance → Analyze Database Structure** geprüft und durchgeführt werden.

Die neuen Felder sind standardmäßig deaktiviert beziehungsweise nicht befüllt. Bestehende Mitarbeiterbeschreibungen, individuelle Detailseiten und Plugin-Konfigurationen können unverändert weiterverwendet werden. Die dynamischen Seitentitel werden in der regulären SHOW-Ansicht automatisch verwendet; Canonical- und Hreflang-Tags werden bei installiertem und entsprechend konfiguriertem TYPO3 CMS SEO angepasst.

### Aktualisierung von älteren Versionen

Bei einem Update von einer älteren Version sind zusätzlich die Hinweise der dazwischenliegenden Versionen zu berücksichtigen.

#### Aktualisierung auf Version 1.5.2

Beim Update von Version 1.5.1 auf 1.5.2 sind keine
Datenbankschemaänderungen erforderlich.

1. Extension-Dateien und Datenbank sichern.
2. Die Extension entsprechend dem Installationsverfahren des Projekts aktualisieren.
3. TYPO3- und PHP-Caches leeren.
4. Prüfen, ob der Upgrade Wizard für die Abteilungsreihenfolge verfügbar ist,
   und ihn bei Bedarf ausführen.
5. Bestehende Plugin-Konfigurationen, Abteilungsreihenfolgen, alphabetische
   Navigation, Suche, Filter und Detailansichten in den eingerichteten Sprachen prüfen.

##### Upgrade Wizard für die Abteilungsreihenfolge

Version 1.5.2 führt einen Upgrade Wizard ein, der gespeicherte UIDs
übersetzter Abteilungen in bestehenden Plugin-Konfigurationen durch
die UIDs der Originaldatensätze ersetzt.

Die konfigurierte Abteilungsreihenfolge und die übrigen
FlexForm-Einstellungen bleiben erhalten.

Den Wizard bei Bedarf ausführen, bevor bestehende
Plugin-Konfigurationen bearbeitet und gespeichert werden.

**TYPO3-Backend (Composer und Classic Mode)**

Im Backend zu folgendem Modul wechseln:

**System → Upgrade → Upgrade Wizard**

Nach folgendem Wizard suchen:

**Employee Directory: Migrate department order**

Den Wizard ausführen, sofern er als ausstehend angezeigt wird.

**Kommandozeile (Composer)**

Im Hauptverzeichnis des TYPO3-Projekts die verfügbaren Upgrade Wizards prüfen:

```bash
vendor/bin/typo3 upgrade:list
```

Falls der Employee-Directory-Wizard aufgeführt wird, ausführen:

```bash
vendor/bin/typo3 upgrade:run employeeDirectory_departmentOrder
```

Unter DDEV diesen Befehlen `ddev exec` voranstellen.

**Verhalten bei der Migration**

- UIDs von Originaldatensätzen bleiben erhalten.
- UIDs übersetzter Abteilungen werden durch die Original-UIDs ersetzt.
- Die konfigurierte Abteilungsreihenfolge bleibt erhalten.
- Doppelte Abteilungszuordnungen werden entfernt.
- Unbekannte Abteilungs-UIDs bleiben erhalten.
- Leere oder ungültige Werte der Abteilungsreihenfolge bleiben unverändert.
- Übersetzte Plugin-Konfigurationen und Workspace-Versionen werden berücksichtigt.
- Workspace-Datensätze werden nicht automatisch veröffentlicht.

Der Wizard ist nur erforderlich, wenn bestehende Plugin-Konfigurationen
migriert werden müssen. Manuelle Datenbankänderungen sind nicht notwendig.

Bei einem Update von einer Version vor 1.5.1 auch die
Aktualisierungshinweise der dazwischenliegenden Versionen beachten.

#### Aktualisierung auf Version 1.5.0

1. Dateien und Datenbank sichern.
2. Die Extension entsprechend dem Installationsverfahren des Projekts aktualisieren.
3. Unter **Admin Tools → Maintenance → Analyze Database Structure** die erforderlichen Schemaänderungen prüfen und durchführen. Dazu gehören Übersetzungsfelder, Indizes und das Feld für die individuelle Detailseite.
4. TYPO3-Caches leeren.
5. Bestehende Mitarbeiterdatensätze, Filter, Detailverknüpfungen und gegebenenfalls Sprachversionen prüfen.

#### Aktualisierung auf Version 1.4.0

Vor der Aktualisierung Dateien und Datenbank sichern und anschließend den TYPO3-Cache leeren. Für die neue Darstellungsoption sind keine Datenbankschemaänderungen erforderlich. Der Schalter ist standardmäßig deaktiviert; bestehende Abteilungsansichten bleiben dadurch unverändert.

#### Aktualisierung auf Version 1.3.0

Vor dem Update Dateien und Datenbank sichern. Nach dem Update das Datenbankschema über die TYPO3-Wartungswerkzeuge oder `vendor/bin/typo3 extension:setup` (Composer) abgleichen und TYPO3- sowie PHP-Caches leeren. Die neuen Felder betreffen Abteilungsinformationen und den Zugriff auf Mitarbeiterdatensätze. Anschließend LIST und SHOW sowie die gewählte CSS-Variante prüfen.

#### Aktualisierung auf Version 1.2.0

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
7. Bei getrennten LIST-/SHOW-Plugins in den **Site-Set-Einstellungen** unter der Kategorie für Seitenverknüpfungen **detailPageUid** (Seite mit dem eigenständigen Detail-Plugin) und **listPageUid** (Seite mit dem eigenständigen Listen-Plugin) konfigurieren. Beide Werte stehen standardmäßig auf `0` und müssen für die Navigation zwischen getrennten Seiten auf die jeweiligen Seiten-IDs gesetzt werden. Diese Einstellungen befinden sich in den Site-Set-Einstellungen, nicht in der FlexForm des Plugins.
8. Bei Bedarf Caches leeren und die Frontend-Ausgabe kontrollieren.

Das Site Set importiert `Configuration/TypoScript/setup.typoscript`.

### Plugin-Varianten

| Plugin | Aufgabe | Seitenverknüpfung |
| --- | --- | --- |
| **Employee directory** | Kombinierte filterbare Liste und Detailansicht | Die Detailansicht wird innerhalb des kombinierten Plugins verarbeitet. |
| **Employee list** | Eigenständige Mitarbeiterliste | **Page for employee profiles** (`detailPageUid`) auf die Seite mit **Employee detail** setzen. |
| **Employee detail** | Eigenständiges Mitarbeiterprofil | **Page for employee list** (`listPageUid`) auf die Seite mit **Employee list** setzen. |

Für die Navigation zwischen getrennten LIST-/SHOW-Seiten müssen **beide** Seiten-IDs unter **Sites → Settings → Employee Directory → Page linking** eingetragen werden.

### Anzeige- und Filtereinstellungen

* **Sites → Settings → Employee Directory → Filter:** Namenssuche, Funktionsfilter, Abteilungsfilter und alphabetischen Filter einzeln ein-/ausblenden. Sind alle drei Formularfilter ausgeschaltet, verschwinden auch die Schaltflächen zum Anwenden und Zurücksetzen; der alphabetische Filter ist unabhängig davon. Die alphabetische Navigation passt sich der aktuellen Frontend-Sprache an und wird bei Bedarf dynamisch erweitert.
* **Sites → Settings → Employee Directory → Appearance:** Zwischen **Standalone CSS** und **Bootstrap CSS** wechseln. Je nach Auswahl wird das entsprechende Stylesheet eingebunden. Für die Bootstrap-Variante muss Bootstrap separat vorhanden sein.
* **Sites → Settings → Employee Directory:** Frontend-Beschriftungen optional überschreiben. Leere Überschreibungen verwenden wieder die übersetzten Standardbeschriftungen.
* **Inhaltselement → Plugin → Darstellung:** Unter **Darstellung der Mitarbeiterliste** zwischen **Standardansicht** und **Nach Abteilungen gruppiert** wählen. Die Standardansicht bleibt unverändert. Im Gruppierungsmodus erscheinen Abteilungsüberschriften über den zugehörigen Cards. Der alphabetische Filter bezieht sich auf den **Nachnamen**, nicht auf die Abteilung.
* **Inhaltselement → Plugin → Darstellung:** Bei Auswahl von **Nach Abteilungen gruppiert** lassen sich unter **Reihenfolge der Abteilungen** Abteilungen aus der gewählten Datensatzablage auswählen und in eine gewünschte Reihenfolge bringen. Ausgewählte Abteilungen erscheinen zuerst in der festgelegten Reihenfolge, nicht ausgewählte anschließend in sprachgerechter alphabetischer Reihenfolge. Gruppen ohne sichtbare Mitarbeiter werden nicht ausgegeben; Mitarbeiter ohne Abteilung stehen in der letzten Gruppe. Bleibt die individuelle Reihenfolge leer, werden die Abteilungen sprachgerecht alphabetisch sortiert. Die Abteilungsbezeichnungen erscheinen in der Sprache des Plugins, während intern die UIDs der Originaldatensätze gespeichert werden. Dies ermöglicht eine konsistente Abteilungsreihenfolge in den Sprachversionen. Die Einstellung betrifft ausschließlich LIST, nicht SHOW.
* **Inhaltselement → Plugin → Darstellung:** Bei **Nach Abteilungen gruppiert** erscheint der Schalter **Abteilungsüberschriften ausblenden**. Ist er aktiviert, entfallen die Überschriften, Beschreibungen und Links der Abteilungen. Alle Mitarbeiterkarten bilden ein durchgehendes Raster; die unter **Reihenfolge der Abteilungen** festgelegte Sortierung bleibt bestehen. Standardmäßig ist der Schalter deaktiviert. Die Einstellung betrifft ausschließlich LIST, nicht SHOW.
* **Inhaltselement → Plugin → Card-Inhalte:** Funktion, Abteilung, Telefon, E-Mail, Standort, Raum und Sprechzeiten einzeln ein-/ausblenden.
* **Inhaltselement → Plugin → Bilder:** Mitarbeiterfotos und Platzhalter bei fehlendem Foto ein-/ausblenden. Bei deaktivierter Fotoanzeige wird auch kein Platzhalter angezeigt.

Die Schalter für Karteninhalte und Bilder betreffen **nur die LIST-Darstellung**, nicht die Felder in der **SHOW-Detailansicht**. Der Ausgangspunkt für die Datensatzablage muss wie oben beschrieben im Listen-Plugin eingerichtet sein.

### Abteilungsinformationen

Im Abteilungsdatensatz kann optional eine Beschreibung hinterlegt und als Unterzeile oder Absatz dargestellt werden. Ein optionaler Link führt zu weiterführenden Informationen. Beschreibung und Link erscheinen in der nach Abteilungen gruppierten LIST-Ansicht oberhalb der zugehörigen Cards; die ungegliederte Liste bleibt davon unberührt. Der Link verwendet ein Pfeilsymbol mit sichtbarem Tastaturfokus.

## Sprechende URLs (Route Enhancer)

TYPO3 erzeugt ohne passende Routing-Konfiguration für Detailansichten gegebenenfalls URLs mit Extbase-Query-Parametern. Für lesbare Mitarbeiter-URLs kann in der **Site-Konfiguration der jeweiligen Website** (`config/sites/<site-identifier>/config.yaml`, je nach Projektstruktur) ein Route Enhancer eingerichtet werden. **Die Extension unterstützt Detailaufrufe mit und ohne Route Enhancer und installiert diese Konfiguration nicht automatisch.**

Das folgende vollständige Beispiel enthält zwei Varianten: einen Route Enhancer für das kombinierte Plugin auf Seite **3** und einen zweiten für das eigenständige Detail-Plugin auf Seite **5**. **Diese Seiten-IDs sind Beispiele und müssen an die eigene Installation angepasst werden.** Wer nur das kombinierte Plugin verwendet, benötigt nur den ersten Enhancer.

```yaml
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

* `limitToPages` begrenzt jeden Enhancer auf die tatsächlich zugehörige Plugin-Seite. Ohne diese Begrenzung können sich die beiden Enhancer gegenseitig beeinflussen und die Zuordnung des `employee`-Arguments beeinträchtigen.
* `routeFieldName: slug` verweist auf das Slug-Feld des Mitarbeiterdatensatzes. Das Feld muss für den jeweiligen Datensatz korrekt befüllt sein.
* Für getrennte LIST-/SHOW-Plugins müssen zusätzlich `detailPageUid` und `listPageUid` in den **Site-Set-Einstellungen** auf die jeweiligen Seiten zeigen.
* **Mehrere TYPO3-Sites:** In einem früheren Test konnten Mitarbeiter aus einer Datensatzablage unterhalb einer anderen Site über den konfigurierten Extbase-Ausgangspunkt gelistet werden, während die Slug-Auflösung des `PersistedAliasMapper` zu 404 führte. Ein Mitarbeiter in einer Datensatzablage innerhalb des Demo-Site-Baums ließ sich dagegen per Slug aufrufen. Dies ist eine Beobachtung aus unserer Installation, kein allgemeiner Nachweis über sämtliche TYPO3-Konfigurationen. Prüfe bei 404 daher auch die Site-Zugehörigkeit und den Speicherort der Datensätze.
* Jede TYPO3-Site benötigt ihre eigene passende Site-Konfiguration und die richtigen `limitToPages`-Werte. Nach Änderungen gegebenenfalls TYPO3-Caches leeren.

## Bedienung

Besucher können Mitarbeiter nach Nachnamen suchen sowie nach Funktion, Abteilung und Anfangsbuchstaben des Nachnamens filtern. Sofern verfügbar, führt der Button **„Mehr erfahren“** zur Detailansicht oder zu einer individuell verknüpften TYPO3-Seite. In der regulären SHOW-Ansicht führt **„Übersicht“** zurück zur ungefilterten Mitarbeiterliste.

### Sichtbarkeit und Zugriff auf Mitarbeiterdatensätze

Im Reiter **Zugriff** des Mitarbeiterdatensatzes können Redakteure neben **„Datensatz verbergen“** den Veröffentlichungsbeginn, das Veröffentlichungsende und Frontend-Benutzergruppen einstellen.

Diese Einschränkungen gelten für LIST und SHOW. Nicht zugängliche Mitarbeiter werden nicht gelistet; ein direkter Aufruf eines nicht verfügbaren Mitarbeiterprofils liefert einen 404-Fehler. Für die Auswahl von Frontend-Benutzergruppen muss mindestens eine entsprechende Gruppe angelegt sein.

### Gestaltung der Mitarbeiterdetailansicht

Für jedes Mitarbeiterprofil stehen drei Möglichkeiten zur Verfügung:

| Variante | Darstellung |
| --- | --- |
| Reguläre Detailansicht mit Beschreibung | Die gewohnten Mitarbeiterinformationen und die Rich-Text-Beschreibung werden in SHOW ausgegeben. |
| Reguläre Detailansicht mit Seiteninhalten | Die gewohnten Mitarbeiterinformationen bleiben erhalten; anstelle der Beschreibung werden TYPO3-Inhaltselemente einer ausgewählten Seite eingebunden. |
| Individuelle TYPO3-Detailseite | Eine verknüpfte TYPO3-Seite ersetzt die reguläre SHOW-Ansicht vollständig. |

Die Einstellungen werden im Reiter **Detailansicht** des Mitarbeiterdatensatzes vorgenommen und können für einzelne Mitarbeiterübersetzungen unterschiedlich konfiguriert werden.

#### Beschreibung im Mitarbeiterdatensatz

Ohne weitere Konfiguration wird die Rich-Text-Beschreibung wie gewohnt in der regulären Detailansicht ausgegeben. Sie eignet sich beispielsweise für eine Vorstellung, biografische Angaben oder ein persönliches Leitmotiv.

#### TYPO3-Inhaltselemente in der regulären SHOW-Ansicht

Ab Version 1.6.0 können Redakteure die Beschreibung durch reguläre TYPO3-Inhaltselemente aus einer ausgewählten Seite ersetzen. Dadurch lassen sich Profile flexibler gestalten, ohne eine vollständig eigenständige Mitarbeiterdetailseite erstellen zu müssen.

Im Reiter **Detailansicht** stehen folgende Einstellungen zur Verfügung:

| Einstellung | Bedeutung |
| --- | --- |
| **Seiteninhalte verwenden** | Aktiviert die Einbindung von TYPO3-Inhaltselementen anstelle der Beschreibung. |
| **Seite mit Inhaltselementen** | Legt die Quellseite fest, deren Inhaltselemente in SHOW verwendet werden. |
| **Beschreibung als Fallback verwenden** | Gibt die Beschreibung aus, wenn keine Seiteninhalte verfügbar sind. |

**Einrichtung:**

1. Eine geeignete Inhaltsseite innerhalb derselben TYPO3-Site anlegen oder auswählen.
2. Die anzuzeigenden Inhaltselemente in der Spalte **Normal** (`colPos = 0`) erstellen.
3. Den Mitarbeiterdatensatz öffnen, in den Reiter **Detailansicht** wechseln und **Seiteninhalte verwenden** aktivieren.
4. Die Seite mit den Inhaltselementen auswählen.
5. Bei Bedarf **Beschreibung als Fallback verwenden** einschalten.
6. Speichern und die Ausgabe in der regulären SHOW-Ansicht kontrollieren.

Es werden ausschließlich Inhaltselemente aus der Spalte **Normal** verwendet. Die Ausgabe erfolgt über die TYPO3-Inhaltsrendering-Konfiguration des Projekts. Die Extension berücksichtigt die Sprachkonfiguration, Sichtbarkeit und Zugriffsberechtigungen der Quellseite (einschließlich übergeordneter Seiten) und ihrer Inhalte. Mitarbeiterprofile werden bei Änderungen der eingebundenen Inhalte über die TYPO3-Cache-Mechanismen aktualisiert. Eigene Employee-Directory-Plugins werden nicht erneut als Seiteninhalte eingebunden.

#### Verhalten des Beschreibungs-Fallbacks

| Seiteninhalte verwenden | Seiteninhalte verfügbar | Beschreibungs-Fallback | Ausgabe |
| --- | --- | --- | --- |
| Nein | – | – | Mitarbeiterbeschreibung, sofern vorhanden |
| Ja | Ja | Beliebig | Seiteninhalte |
| Ja | Nein | Ja | Mitarbeiterbeschreibung, sofern vorhanden |
| Ja | Nein | Nein | Keine Beschreibung und keine Seiteninhalte |

Seiteninhalte und Mitarbeiterbeschreibung werden nicht gleichzeitig ausgegeben. Die Verfügbarkeit der Seiteninhalte wird bei der Darstellung des Profils ermittelt.

#### Individuelle Detailseiten

Im Reiter **Detailansicht** kann optional eine individuelle TYPO3-Seite verknüpft werden. Sie hat Vorrang vor den beiden regulären SHOW-Varianten und ersetzt das Mitarbeiterprofil unabhängig davon, ob eine Beschreibung oder eingebundene Seiteninhalte hinterlegt sind.

Ist eine individuell zugewiesene Detailseite nicht erreichbar, erfolgt bewusst kein automatischer Rückfall auf die reguläre Mitarbeiterdetailansicht. Die explizite Seitenzuweisung hat Vorrang.

Inhalte, Seitentitel, Suchmaschineninformationen und Rücknavigation zum Mitarbeiterverzeichnis werden auf der individuellen Seite selbst eingerichtet.

#### Wann erscheint „Mehr erfahren“?

| Konfiguration des Mitarbeiterdatensatzes | Button |
| --- | --- |
| Individuelle Detailseite mit gültiger Seitenverknüpfung | Ja, Link zur individuellen Seite |
| Reguläre Detailansicht mit Beschreibung | Ja |
| Reguläre Detailansicht ohne Beschreibung | Nein |
| Seiteninhalte aktiviert und Quellseite zugewiesen | Ja, Link zur regulären SHOW-Ansicht |
| Seiteninhalte aktiviert, keine Quellseite zugewiesen, Fallback aktiviert und Beschreibung vorhanden | Ja |
| Seiteninhalte aktiviert, keine Quellseite zugewiesen und kein nutzbarer Beschreibungs-Fallback | Nein |

Für das eigenständige LIST-Plugin muss zusätzlich eine gültige Detail-Seiten-ID (`detailPageUid`) eingerichtet sein, wenn auf die reguläre SHOW-Ansicht verlinkt werden soll.

Der Button kann bei zugewiesener Inhaltsseite auch dann erscheinen, wenn dort zum Zeitpunkt des Detailaufrufs keine verfügbaren Inhaltselemente vorhanden sind. Eine Prüfung sämtlicher Seiteninhalte erfolgt erst in SHOW.

## Suchmaschinenoptimierung (SEO)

### Dynamische Seitentitel

Die reguläre SHOW-Ansicht stellt TYPO3 automatisch den Vor- und Nachnamen des jeweiligen Mitarbeiters als Seitentitel zur Verfügung. Bei übersetzten Mitarbeiterdatensätzen wird der lokalisierte Name verwendet. Die Zusammensetzung des vollständigen Seitentitels, beispielsweise zusammen mit dem Website-Titel, erfolgt weiterhin über TYPO3.

Diese Funktion benötigt TYPO3 CMS SEO nicht. Die LIST-Ansicht und individuell verknüpfte TYPO3-Detailseiten behalten ihre eigenen Seitentitel.

### Canonical-Tags

Bei installiertem und entsprechend konfiguriertem TYPO3 CMS SEO verweist der Canonical-Tag der regulären SHOW-Ansicht auf die URL des aktuell angezeigten Mitarbeiterprofils in der jeweiligen Sprache, anstatt lediglich auf die übergeordnete Detailseite.

Dabei wird die Routing-Konfiguration der Website berücksichtigt. Dies funktioniert sowohl mit sprechenden URLs als auch mit den notwendigen Extbase-Query-Parametern; nicht zum Profil gehörende Plugin-Parameter werden von der Extension nicht gezielt übernommen. Globale URL-Einstellungen des Projekts bleiben zu berücksichtigen.

Explizit redaktionell konfigurierte Canonical-URLs, die TYPO3-Einstellungen zur Deaktivierung von Canonical-Tags beziehungsweise zur Nichtindexierung und die native Behandlung von Seiten mit übernommenen Inhalten (`content_from_pid`) haben Vorrang.

### Hreflang-Tags

Hreflang-Tags verbinden die tatsächlich verfügbaren Sprachversionen eines Mitarbeiterprofils. Employee Directory berücksichtigt die von TYPO3 bereitgestellten Sprachalternativen und die Verfügbarkeit des jeweiligen Mitarbeiterdatensatzes in der Zielsprache.

* Es werden nur zugängliche Mitarbeiterprofile in der Standardsprache oder mit einer tatsächlich vorhandenen Übersetzung als Sprachalternativen berücksichtigt.
* Ein auf die Standardsprache zurückgefallener Mitarbeiterdatensatz gilt nicht als eigenständige Übersetzung.
* Gibt es nur eine verfügbare Sprachversion oder zeigt die aktuelle Ansicht lediglich einen Sprach-Fallback, werden keine mitarbeiterbezogenen Hreflang-Tags ausgegeben.
* Der von TYPO3 bereitgestellte `x-default`-Verweis wird, sofern die Standardsprachversion des Profils verfügbar ist, auf dieses Profil ausgerichtet.
* Sprachvarianten mit einer individuell zugewiesenen Detailseite werden nicht als alternative reguläre SHOW-Ansichten ausgegeben. Deren SEO-Verknüpfungen werden auf den individuellen TYPO3-Seiten gepflegt.

### Optionales TYPO3 CMS SEO

| Funktion | Ohne TYPO3 CMS SEO | Mit TYPO3 CMS SEO |
| --- | --- | --- |
| Dynamischer Seitentitel | Ja | Ja |
| Mitarbeiterbezogene Canonical-Tags | – | Ja |
| Mitarbeiterbezogene Hreflang-Tags | – | Ja, bei verfügbaren Übersetzungen |

Individuelle SEO-Titel, Meta-Beschreibungen und Open-Graph-Angaben pro Mitarbeiter gehören noch nicht zum Funktionsumfang der Extension.

## Sprachen und mehrsprachige Datensätze

Employee Directory unterstützt zwölf Sprachen.

| Sprache | Locale | Frontend | Backend |
| --- | --- | --- | --- |
| Englisch | `en` | Ja | Ja |
| Deutsch | `de` | Ja | Ja |
| Plattdeutsch | `nds_DE` | Ja | – |
| Russisch | `ru` | Ja | Ja |
| Französisch | `fr` | Ja | Ja |
| Niederländisch | `nl` | Ja | Ja |
| Italienisch | `it` | Ja | Ja |
| Spanisch | `es` | Ja | Ja |
| Dänisch | `da` | Ja | Ja |
| Polnisch | `pl` | Ja | Ja |
| Schwedisch | `sv` | Ja | Ja |
| Tschechisch | `cs` | Ja | Ja |

Plattdeutsch steht für Frontend-Beschriftungen zur Verfügung.
Die übrigen elf Sprachen umfassen Frontend- und Backend-Oberflächenübersetzungen. Die drei neuen Backend-Felder für Seiteninhalte und die zugehörigen Erläuterungen sind in allen elf Backend-Sprachen verfügbar.

Oberflächenbeschriftungen und Datensatzübersetzungen werden getrennt gepflegt.
Eine Übersetzung der Oberfläche übersetzt nicht automatisch Mitarbeiter-,
Abteilungs- oder Funktionsdatensätze.

Die Locale-Kennungen in der Tabelle beziehen sich auf die mitgelieferten
Übersetzungen. Die passenden Site-Locales und das gewünschte
Sprach-Fallback-Verhalten werden in TYPO3 konfiguriert.

### Einrichtung eines mehrsprachigen Mitarbeiterverzeichnisses

1. Die benötigten Sprachen und das gewünschte Fallback-Verhalten in der TYPO3-Site-Konfiguration einrichten.
2. Die Seite mit dem Mitarbeiterverzeichnis und bei getrennten Plugins auch die Seite mit der regulären SHOW-Ansicht übersetzen. Sicherstellen, dass die übersetzten Seiten und Plugin-Inhaltselemente aktiviert sind.
3. Den Ordner für die Datensatzablage bei Bedarf für den TYPO3-Backend-Workflow übersetzen.
4. Mitarbeiter-, Abteilungs- und Funktionsdatensätze mit den TYPO3-Übersetzungswerkzeugen übersetzen und die Übersetzungen aktivieren.
5. Die Zuordnungen der Mitarbeiter zu den ursprünglichen Abteilungs- und Funktionsdatensätzen beibehalten. TYPO3 löst deren Übersetzungen im Frontend auf.
6. Bei Verwendung von individuellen Detailseiten oder eingebundenen Seiteninhalten die erforderlichen Seiten- und Inhaltselementübersetzungen einrichten und die sprachabhängigen Mitarbeiterzuweisungen prüfen.
7. Liste, Filteroptionen, Detailansichten, dynamische Seitentitel und Navigation in jeder Sprache überprüfen. Bei installiertem TYPO3 CMS SEO auch Canonical- und Hreflang-Tags kontrollieren.

Bei einem entsprechend konfigurierten Fallback auf die Standardsprache können nicht übersetzte Datensätze weiterhin in ihrer ursprünglichen Sprache erscheinen, während die Oberflächenbeschriftungen der aktuellen Frontend-Sprache folgen.

### Übersetzbare Mitarbeiternamen

Vor- und Nachnamen von Mitarbeitern können unabhängig voneinander
über den TYPO3-Übersetzungsworkflow lokalisiert werden.

Redakteure können die Synchronisierung mit dem Originaldatensatz
beibehalten oder eine sprachspezifische Schreibweise des Namens hinterlegen.

Der lokalisierte Nachname wird verwendet für:

- Die Anzeige in LIST und SHOW.
- Die Erzeugung des dynamischen Seitentitels der SHOW-Ansicht zusammen mit dem lokalisierten Vornamen.
- Die alphabetische Filterung.
- Die Nachnamenssuche.
- Die sprachgerechte Mitarbeitersortierung.

Dadurch lassen sich Mitarbeiternamen in der jeweiligen sprachgerechten
Schreibweise oder im entsprechenden Schriftsystem anzeigen und suchen.

### Sprachabhängige Alphabete

Die alphabetische Navigation richtet sich nach dem Locale
der aktuellen Frontend-Sprache.

| Sprache | Besonderheiten des Alphabets |
| --- | --- |
| Schwedisch | A–Z, gefolgt von Å, Ä und Ö |
| Dänisch | A–Z, gefolgt von Æ, Ø und Å |
| Polnisch | Polnisches Alphabet mit seinen sprachspezifischen Buchstaben |
| Tschechisch | Vollständiges Alphabet mit 42 Buchstaben, einschließlich CH zwischen H und I |
| Spanisch | Ñ zwischen N und O |
| Russisch | Kyrillisches Alphabet mit 33 Buchstaben |
| Übrige unterstützte Sprachen | Standardnavigation A–Z |

Anfangszeichen werden entsprechend der jeweiligen Sprache normalisiert.
Beispielsweise wird Ä im Deutschen dem Buchstaben A zugeordnet,
bleibt im Schwedischen jedoch ein eigenständiger Buchstabe.

Anfangszeichen, die nach der Normalisierung nicht zum Standardalphabet
gehören, werden bei Bedarf dynamisch ergänzt.

Dazu können fremdsprachige Buchstaben, Ziffern und Sonderzeichen gehören.
Eine optische Trennlinie grenzt sie in beiden CSS-Varianten
vom Standardalphabet ab.

Aktive alphabetische Filter bleiben auch dann zugänglich, wenn
kombinierte Such- und Filterkriterien keine passenden Mitarbeiter ergeben.

### Sprachgerechte Sortierung

Die Mitarbeitersortierung verwendet den PHP-Intl-Collator und richtet
sich nach dem Locale der aktuellen Frontend-Sprache.

Mitarbeiter werden zunächst nach Nachnamen und anschließend nach Vornamen sortiert.

Auch Funktionen, Abteilungen und Abteilungsgruppen werden sprachgerecht
sortiert. Für Funktions- und Abteilungsbezeichnungen wird die natürliche
numerische Sortierung unterstützt.

Individuell konfigurierte Abteilungsprioritäten haben Vorrang vor
der alphabetischen Abteilungssortierung.

### Tolerante Nachnamenssuche

Die Nachnamenssuche unterscheidet weder Groß- und Kleinschreibung
noch diakritische Zeichen. Gängige alternative Schreibweisen werden
ebenfalls unterstützt.

| Nachname | Beispielhafte Suchbegriffe |
| --- | --- |
| Ängström | Ängström, Angstrom, Aengstroem |
| Knatterbüx | Knatterbüx, Knatterbux, Knatterbuex |
| Ågaard | Ågaard, Agaard, Aagaard |
| Østergaard | Østergaard, Ostergaard, Oestergaard |
| Łukaszewicz | Łukaszewicz, Lukaszewicz |
| Żukowski | Żukowski, Zukowski |
| Černý | Černý, Cerny |
| Úlehla | Úlehla, Ulehla |

Auch die Suche nach Teilen des Nachnamens wird unterstützt.

Die alphabetische Filterung bleibt sprachabhängig, während die
Nachnamenssuche bewusst Unterschiede bei diakritischen Zeichen
und gängigen alternativen Schreibweisen toleriert.

### Sprachabhängige Detailansichten

Die Wahl der Detailansicht kann für jede Übersetzung eines Mitarbeiterdatensatzes separat getroffen werden. Beispielsweise sind folgende Kombinationen möglich:

| Sprache | Konfiguration | Ergebnis |
| --- | --- | --- |
| Deutsch | Individuelle Detailseite zugewiesen | Eigenständige TYPO3-Seite |
| Englisch | Keine individuelle Seite, Seiteninhalte deaktiviert, Beschreibung vorhanden | Reguläre SHOW-Ansicht mit Beschreibung |
| Französisch | Keine individuelle Seite, Seiteninhalte aktiviert, Quellseite zugewiesen | Reguläre SHOW-Ansicht mit eingebundenen Inhaltselementen |

Bei individuellen Detailseiten und eingebundenen Seiteninhalten die erforderlichen Seiten- und Inhaltselementübersetzungen einrichten und aktivieren. Sprachabhängige Zuweisungen können im jeweiligen Mitarbeiterdatensatz vorgenommen werden.

Das in TYPO3 konfigurierte Sprach-Fallback-Verhalten bestimmt, welche Datensätze und Seiteninhalte in einer Sprache verfügbar sind. Der optionale Beschreibungs-Fallback entscheidet unabhängig davon, ob die Mitarbeiterbeschreibung ausgegeben wird, wenn keine Seiteninhalte zur Verfügung stehen.

## Integration mit TYPO3 News

Die Einbindung regulärer TYPO3-Inhaltselemente erlaubt auch die Verwendung weiterer TYPO3-Plugins in einer Mitarbeiterdetailansicht, beispielsweise eines News-Plugins. Eine projektspezifische Integration kann es ermöglichen, zugehörige Meldungen anzuzeigen und bei Navigation zwischen News-Liste, News-Detail und Mitarbeiterprofil den Mitarbeiterkontext zu erhalten.

Ein vollständiges Konfigurationsbeispiel mit TypoScript und Fluid-Anpassungen befindet sich in der separaten Dokumentation [News-Integration](Documentation/NewsIntegration.de.md).

TYPO3 News ist keine Pflichtabhängigkeit von Employee Directory. Die Anpassungen werden nur bei Bedarf im eigenen Projekt eingerichtet. Eingebundene Drittanbieter-Plugins können eigene Metadaten oder Navigationslogik erzeugen; deren Zusammenspiel mit den Profilen ist projektspezifisch zu prüfen.

## Bekannte Einschränkungen und bewusstes Systemverhalten

* Eine Seitennavigation (Pagination) für umfangreiche Mitarbeiterverzeichnisse ist noch nicht vorhanden.
* Mehrere unabhängig filterbare Plugin-Instanzen auf derselben Seite sind noch nicht getestet.
* Route Enhancer für sprechende URLs müssen projektspezifisch eingerichtet werden.
* Bei der Rücknavigation zur Liste werden gesetzte Such- und Filterkriterien noch nicht beibehalten.
* Eingebundene Seiteninhalte stammen ausschließlich aus der Spalte Normal (`colPos = 0`).
* Bei aktivierter Einbindung und zugewiesener Inhaltsseite kann „Mehr erfahren“ auch dann angezeigt werden, wenn aktuell keine Inhaltselemente verfügbar sind. Die Verfügbarkeit wird in SHOW geprüft.
* Ist eine individuell zugewiesene Detailseite nicht erreichbar, erfolgt bewusst kein automatischer Rückfall auf die reguläre Mitarbeiterdetailansicht. Die explizite Seitenzuweisung hat Vorrang.
* Die Integration weiterer Extensions, individuelle TypoScript- und Template-Anpassungen sowie deren Auswirkungen auf Navigation und Metadaten müssen im jeweiligen Projekt geprüft werden.

## Fehlerbehebung

| Problem | Prüfen |
| --- | --- |
| Keine Mitarbeiter sichtbar | Datensatzablage, Speicherort, Sprachkonfiguration, Aktivierung, Veröffentlichungszeiten und Zugriffsrechte der Datensätze. |
| Abteilung oder Funktion fehlt im Filter | Existenz, Erreichbarkeit und Zuordnung zu verfügbaren Mitarbeitern. |
| Darstellung ohne CSS | Site-Set-Abhängigkeiten und gewählte CSS-Variante prüfen. Bootstrap muss separat eingebunden sein. Zusätzliche TypoScript-Datensätze dürfen die Set-Konfiguration nicht unbeabsichtigt löschen. |
| Bilder fehlen | Dateireferenzen, Zugriffsrechte und TYPO3-Bildverarbeitung. |
| Oberflächenbeschriftungen sind übersetzt, Mitarbeiterdaten erscheinen in der Standardsprache | Aktivierung der Seiten, Plugin- und Datensatzübersetzungen sowie die Sprach-Fallback-Einstellungen der Site prüfen. |
| Individuelle Abteilungsreihenfolge ist nach dem Update auf 1.5.2 fehlerhaft | Upgrade Wizard **Employee Directory: Migrate department order** bei Bedarf ausführen und die Reihenfolge kontrollieren. |
| Upgrade Wizard für die Abteilungsreihenfolge wird nicht angezeigt | Der Wizard ist nur ausstehend, wenn migrationsbedürftige Plugin-Konfigurationen vorliegen. Extension-Aktivierung und TYPO3-/PHP-Caches prüfen. |
| Zusätzliche Buchstaben, Ziffern oder Sonderzeichen erscheinen hinter dem Standardalphabet | Beabsichtigt: Anfangszeichen außerhalb des Standardalphabets der aktuellen Sprache werden dynamisch ergänzt und optisch abgetrennt. |
| Ein aktiver alphabetischer Filter bleibt sichtbar, obwohl keine Mitarbeiter gefunden werden | Beabsichtigt, damit der Filter weiterhin erreichbar ist. Filter anpassen oder zurücksetzen. |
| Detailaufruf oder Slug-URL führt zu 404 | Sichtbarkeit, Zugriffsrechte, Sprache, Mitarbeiterdatensatz, Slug, Site-Zugehörigkeit und Routing einschließlich `limitToPages` prüfen. |
| Rücklink der eigenständigen SHOW-Ansicht fehlt oder erzeugt in älteren Versionen eine `RequiredArgumentMissingException` | `listPageUid` in **Sites → Settings → Employee Directory → Page linking** auf die tatsächliche Seite der eigenständigen Liste setzen; auch `detailPageUid` kontrollieren. |
| Eingebundene Seiteninhalte fehlen | **Seiteninhalte verwenden**, die zugewiesene Quellseite, Spalte Normal (`colPos = 0`), Sprachkonfiguration, Zugriff, Sichtbarkeit und TypoScript-Ausgabe prüfen. |
| Beschreibungs-Fallback wird nicht angezeigt | Schalter **Beschreibung als Fallback verwenden** und befüllte Beschreibung prüfen. Bei verfügbaren Seiteninhalten wird die Beschreibung bewusst nicht angezeigt. |
| Mitarbeiterbeschreibung fehlt oder Rich Text wird anders dargestellt | Beschreibung, Auswahl der Detailvariante, Rich-Text-Editor und wirksame TypoScript-Konfiguration prüfen. |
| Button „Mehr erfahren“ fehlt | Gültige individuelle Seitenverknüpfung, Beschreibung oder aktivierte Seiteninhalte prüfen. Für getrennte LIST-/SHOW-Plugins auch die Seitenverknüpfung `detailPageUid` prüfen. |
| Dynamischer Seitentitel fehlt | Reguläre SHOW-Ansicht, Site-Set-Einbindung, TypoScript-Konfiguration der PageTitleProvider und mögliche Überschreibungen im Projekt prüfen. |
| Canonical- oder Hreflang-Tags fehlen | Prüfen, ob TYPO3 CMS SEO installiert und eingerichtet ist; die native Canonical-Konfiguration und verfügbaren Seiten- und Mitarbeiterübersetzungen kontrollieren. Sprach-Fallbacks sind keine eigenständigen Mitarbeiterübersetzungen. |
| Änderungen werden im Frontend nicht sichtbar | Datensatz- und Sprachzuordnung, Veröffentlichungszeiten, Zugriffsrechte sowie Frontend-, TYPO3- und PHP-Caches prüfen. Bei externen Cache-Ebenen auch deren Invalidierung berücksichtigen. |
| Links eingebundener Drittanbieter-Plugins verlieren den Mitarbeiterkontext | Projektspezifische Routing- und Template-Konfiguration prüfen. Für TYPO3 News siehe [News-Integration](Documentation/NewsIntegration.de.md). |
| Rücknavigation verliert gesetzte Filter | Bekannte Einschränkung: Die reguläre Rücknavigation führt zur ungefilterten Übersicht. |
| Frontend-Benutzergruppen fehlen im Reiter Zugriff | Mindestens eine Frontend-Benutzergruppe anlegen. |
| Nach Update auf 1.2.0: `DepartmentItemsProvider::__construct()` / `Too few arguments` beim Bearbeiten des Plugins | Unter **Admin Tools → Maintenance → Flush TYPO3 and PHP Cache** den TYPO3- und PHP-Cache vollständig leeren, damit der Dependency-Injection-Container neu aufgebaut wird. |
| Nach Update auf 1.6.0: `EmployeePageTitleProvider` wird als nicht verfügbarer Service gemeldet | Datenbankschema abgleichen und unter **Admin Tools → Maintenance → Flush TYPO3 and PHP Cache** den TYPO3- und PHP-Cache vollständig leeren, damit der Dependency-Injection-Container neu aufgebaut wird. |
| ZIP-Upload meldet `Extension employee_directory is not available` | In einer Classic-Installation half es, unter **System → Einstellungen → Extension Configuration → extensionmanager** die Option `automaticInstallation` („Install extensions automatically after download from TER or file upload“) zu deaktivieren, das ZIP erneut hochzuladen und die Extension manuell zu aktivieren. Dies ist ein Hinweis für den beschriebenen Fehlerfall, keine allgemeine Installationsvoraussetzung. |

## Teststand

Die Extension wird in Composer- und Classic-Mode-Installationen getestet.

| Umgebung | Installationsart | Stand |
| --- | --- | --- |
| Lokales DDEV | Composer | Entwicklungs- und Regressionstests für 1.6.0 unter TYPO3 14.3.12 sowie Neuinstallation des lokalen 1.6.0-Paketstands unter TYPO3 14.3.14 |
| Mittwald | Composer | Prüfungen früherer Versionen |
| ALL-INKL | Classic Mode | Aktualisierung von Version 1.5.2 auf 1.6.0 in einer produktiven, mehrsprachigen TYPO3-14.3.14-Installation mit T3SBootstrap |

Die Prüfungen für Version 1.6.0 umfassten insbesondere:

* Kombiniertes LIST-/SHOW-Plugin und getrennte LIST-/SHOW-Plugins, Navigation und bestehende Filterfunktionen.
* Reguläre Mitarbeiterbeschreibungen, eingebundene TYPO3-Inhaltselemente, Beschreibungs-Fallback und individuelle Detailseiten einschließlich ihrer Priorität.
* Mehrsprachige Mitarbeiterprofile und Seiteninhalte, Sprach-Fallbacks, Sichtbarkeit, zeitgesteuerte Veröffentlichung und Zugriffsbeschränkungen.
* Automatische Cache-Invalidierung bei Änderungen von Mitarbeiterdatensätzen, Übersetzungen und eingebundenen Seiteninhalten sowie zeitabhängige Cache-Laufzeiten.
* Dynamische Seitentitel sowie mitarbeiterbezogene Canonical- und Hreflang-Tags.
* Berücksichtigung redaktionell festgelegter Canonical-URLs und TYPO3-Einstellungen zur Nichtindexierung.
* Detailaufrufe mit Extbase-Query-Parametern sowie Route Enhancern mit `StaticRangeMapper` und `PersistedAliasMapper`.
* Projektspezifische Integration mit TYPO3 News.
* Composer-Neuinstallation und Betrieb ohne TYPO3 CMS SEO und TYPO3 News.
* Aktualisierung einer bestehenden Classic-Mode-Installation einschließlich Datenbankschema und Referenzindex.
* PHP-Syntax, XLIFF-Dateien, deutsche und englische Backend-Beschriftungen sowie Übereinstimmung der installierten Dateien mit dem Entwicklungsstand.

Die Angaben beziehen sich auf die jeweils geprüften Entwicklungs- und Installationsstände. Projektspezifische Konfigurationen und die Integration weiterer Extensions sind individuell zu prüfen.

## Ausblick und Roadmap

Employee Directory wird schrittweise weiterentwickelt. Im Mittelpunkt stehen eine einfache Bedienung, eine übersichtliche Konfiguration und ein bewusst begrenzter Funktionsumfang. Die folgenden Punkte sind Ideen beziehungsweise Entwicklungsabsichten, keine zugesagten Funktionen oder Veröffentlichungstermine. Sie gehören nicht zum aktuellen Funktionsumfang.

* **Pluginbezogene Konfiguration:** Weitere bisher über die Site-Set-Einstellungen vorgenommene Einstellungen, beispielsweise die Seitenverknüpfungen, sollen bei Bedarf individuell im Plugin konfigurierbar werden.
* **Individuelle Zusatzfelder:** Erweiterung der Mitarbeiterdatensätze um zusätzliche, vom Administrator definierbare Felder und deren Beschriftungen. Dadurch können projektspezifische Informationen erfasst und ausgegeben werden, ohne den Standardumfang der Extension um zahlreiche fest vorgegebene Felder erweitern zu müssen.
* **Individuelle SEO-Angaben:** Optionaler SEO-Titel und Meta-Beschreibung für einzelne Mitarbeiterprofile.
* **Open Graph:** Individuelle Angaben zu Titel, Beschreibung und Bild für die Darstellung geteilter Mitarbeiterprofile.
* **Pagination:** Seitennavigation für größere Mitarbeiterverzeichnisse.
* **Verbesserte Rücknavigation:** Such- und Filtereinstellungen beim Wechsel von der Detailansicht zurück zur Liste beibehalten.
* **Erweiterte facettierte Filterung:** Die verfügbaren Filteroptionen sollen sich weiter an bereits gewählte Suchkriterien anpassen.
* **Alternative Card-Layouts:** Zusätzlich zur bisherigen Card-Darstellung ist ein kompakteres Layout mit reduzierten Profilinformationen denkbar.
* **Unabhängig wählbare Gruppierung:** Gruppierung (beispielsweise keine, nach Abteilung oder alphabetisch nach Nachnamen) und Card-Layout sollen perspektivisch getrennt konfigurierbar sein.
* **Optionale Adress- und Kartenanzeige:** Ein Adressfeld mit möglicher Kartenintegration auf der Mitarbeiterdetailseite; technische und datenschutzrechtliche Fragen sind noch zu klären.
* **CSV-Import:** Import von Mitarbeiterdaten, beispielsweise aus Excel, als separate, optional installierbare Extension, damit die Haupt-Extension übersichtlich bleibt.

Reihenfolge, Umfang und technische Umsetzung können sich im Laufe der Entwicklung ändern. Eine Zuordnung dieser Ideen zu bestimmten Versionsnummern ist derzeit nicht vorgesehen.

## Screenshots

### Mitarbeiterverzeichnis (LIST)

![Mitarbeiterverzeichnis mit Such- und Filterfunktionen](Documentation/Images/employee-list.webp)

### Klassische Mitarbeiterdetailansicht (SHOW)

![Mitarbeiterdetailansicht mit Mitarbeiterbeschreibung](Documentation/Images/employee-detail.webp)

### Mitarbeiterdetailansicht mit eingebundenen Seiteninhalten

![Mitarbeiterdetailansicht mit TYPO3-Inhaltselementen, Carousel und mehrspaltigem Layout](Documentation/Images/employee-detail-content.webp)

### Backend-Konfiguration der Detailansicht

![Konfiguration der Seiteninhalte und des Beschreibungs-Fallbacks im Mitarbeiterdatensatz](Documentation/Images/employee-backend-detail.webp)

## Lizenz

Diese Extension ist unter der GNU General Public License, Version 2 oder einer späteren Version (GPL-2.0-or-later) lizenziert.

Die Lizenz ist in der [`composer.json`](composer.json) angegeben. Den vollständigen Lizenztext findest du in der Datei [LICENSE](LICENSE).
