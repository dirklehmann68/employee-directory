# Mitarbeiterverzeichnis für TYPO3

[English](README.md) | [Deutsch](README.de.md)

Eine TYPO3-Extension zur Verwaltung von Mitarbeiterprofilen und zur Darstellung eines durchsuchbaren und filterbaren Mitarbeiterverzeichnisses.

> **Projektstand:** Version **1.5.0** wird vorbereitet und ist noch nicht veröffentlicht. Sie ergänzt die Unterstützung für übersetzte Mitarbeiterdatensätze, optionale Verknüpfungen zu individuellen TYPO3-Detailseiten und russische Übersetzungen. Die Release-Prüfung läuft; die abschließenden Testergebnisse und der Veröffentlichungsstand werden vor dem Release dokumentiert.

## Funktionen

* Mitarbeiterdatensätze mit Anrede/Titel, Vorname, Nachname, Bild, Telefon, E-Mail, Raum, Standort, Sprechzeiten und Beschreibung mit Rich-Text-Editor.
* Eigene Datensätze für Abteilungen und Funktionen, die Mitarbeitern zugeordnet werden können.
* Drei Plugin-Varianten: kombiniertes Mitarbeiterverzeichnis (LIST + SHOW), eigenständige Mitarbeiterliste (LIST) und eigenständige Detailansicht (SHOW).
* Mitarbeiterübersicht mit Profilkarten und individuellen Detailansichten.
* **Neu in Version 1.1.0:** Wahlweise Standardansicht oder nach Abteilungen gruppierte Mitarbeiterliste. Die Gruppen werden alphabetisch nach Abteilungsnamen angeordnet; Mitarbeiter innerhalb der Gruppen nach Nach- und Vornamen. Mitarbeiter ohne Abteilung erscheinen in einer eigenen Gruppe am Ende.
* **Neu in Version 1.2.0:** In der nach Abteilungen gruppierten LIST-Ansicht lassen sich ausgewählte Abteilungen über eine sortierbare Auswahl in den Plugin-Einstellungen priorisieren. Nicht ausgewählte Abteilungen bleiben sichtbar und folgen alphabetisch; Mitarbeiter ohne Abteilung stehen weiterhin am Ende. Die Standardansicht und die SHOW-Detailansicht bleiben unverändert.
* **Neu in Version 1.3.0:** Optionale Abteilungsbeschreibung als Unterzeile oder Absatz sowie ein optionaler weiterführender Link in der gruppierten LIST-Ansicht.
* **Neu in Version 1.3.0:** Veröffentlichungsbeginn und -ende (`starttime`, `endtime`) sowie Zugriffsbeschränkung über TYPO3-Frontend-Benutzergruppen (`fe_group`) für Mitarbeiterdatensätze.
* **Neu in Version 1.4.0:** In der nach Abteilungen gruppierten LIST-Ansicht lassen sich Abteilungsüberschriften, Beschreibungen und Links ausblenden. Alle Mitarbeiter erscheinen dann in einem durchgehenden Kartenraster, die konfigurierte Abteilungsreihenfolge bleibt erhalten.
* **Neu in Version 1.5.0:** Unterstützung für übersetzte Mitarbeiterdatensätze in mehrsprachigen TYPO3-Installationen.
* **Neu in Version 1.5.0:** Im Mitarbeiterdatensatz lässt sich optional eine individuelle TYPO3-Seite als Detailseite verknüpfen.
* Suche nach Nachnamen, Filter nach Abteilung und Funktion sowie alphabetischer A–Z-Filter für Nachnamen.
* In den Auswahllisten erscheinen nur Abteilungen und Funktionen, die Mitarbeiterdatensätzen zugeordnet sind.
* Deutsche, englische, plattdeutsche und russische Oberflächenübersetzungen.
* Integration über ein TYPO3 Site Set mit wählbarem eigenständigem CSS oder Bootstrap-orientiertem CSS.
* Konfigurierbare Filter, Karteninhalte, Bilder, Platzhalter und Frontend-Beschriftungen.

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

Vor der Aktualisierung Dateien und Datenbank sichern. Nach der Aktualisierung der Extension die erforderlichen Datenbankschemaänderungen mit den TYPO3-Wartungswerkzeugen prüfen und durchführen. Anschließend den TYPO3-Cache leeren. Wir empfehlen, die Aktualisierung vor dem produktiven Einsatz in einer Testumgebung zu prüfen.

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

Mit dem Schalter **„Datensatz verbergen“** lässt sich die Anzeige eines Mitarbeiters im Frontend unterbinden. In einem früheren Test wurden die getrennten LIST- und SHOW-Plugins mit neu angelegten Datensätzen in einer frischen TYPO3-14.3.10-Composer-Installation erfolgreich geprüft. Dieser Test stellt keine erneute Abnahme der Version 1.5.0 dar. Noch offene Grenzfälle sind weiter unten aufgeführt.

Der **„Mehr erfahren“**-Button führt vorrangig zur individuellen TYPO3-Detailseite, sofern im Mitarbeiterdatensatz eine solche Seite verknüpft ist. Dafür ist keine Beschreibung im Mitarbeiterdatensatz erforderlich. Ist die verknüpfte Seite ausgeblendet oder gelöscht, wird der Button nicht angezeigt; es erfolgt kein automatischer Rückfall auf die SHOW-Detailansicht. Ist keine individuelle Detailseite hinterlegt, erscheint der Button bei vorhandener Beschreibung und führt zur regulären SHOW-Detailansicht. Bei getrennten LIST-/SHOW-Plugins verwendet diese die konfigurierte Detailseite; über den Button **„Übersicht“** gelangt man zurück zur konfigurierten Listenseite.

### Sichtbarkeit und Zugriff auf Mitarbeiterdatensätze (ab Version 1.3.0)

Im Reiter **Zugriff** können zusätzlich zum Verbergen eines Datensatzes der Veröffentlichungsbeginn, das Veröffentlichungsende und Frontend-Benutzergruppen eingestellt werden. Die Einschränkungen gelten für LIST und SHOW. Im Test wurden nicht zugängliche Mitarbeiter nicht gelistet; direkte Detailaufrufe lieferten einen 404-Fehler.

Die Auswahl der Frontend-Benutzergruppen war in der Testinstallation erst sichtbar, nachdem mindestens eine Frontend-Benutzergruppe angelegt worden war. Dieses Verhalten wurde auch bei einem TYPO3-Core-Inhaltselement beobachtet.

## Sprachen

Oberflächenübersetzungen sind auf Deutsch, Englisch und Russisch verfügbar. Zusätzlich ist eine plattdeutsche Frontend-Übersetzung enthalten. Mitarbeiter-, Abteilungs- und Funktionsdatensätze unterstützen den TYPO3-Übersetzungsworkflow. Oberflächenübersetzungen und Übersetzungen dieser Datensätze werden getrennt gepflegt; eine übersetzte Oberfläche übersetzt die Datensatzinhalte nicht automatisch.

## Bekannte Einschränkungen

* Der A–Z-Filter bezieht sich auf Nachnamen. Die Suche nach Umlauten kann von der Datenbank-Kollation abhängen.
* Eine Seitennavigation (Pagination) für umfangreiche Verzeichnisse ist noch nicht vorhanden.
* Mehrere unabhängig filterbare Plugin-Instanzen auf derselben Seite sind noch nicht getestet.
* Ein Route Enhancer für sprechende URLs wird nicht automatisch mitgeliefert; ein vollständiges Konfigurationsbeispiel steht oben.
* Die Rücknavigation zur Liste erhält gesetzte Filter noch nicht.
* Die Navigation zwischen getrennten LIST-/SHOW-Plugins wurde in der frischen Installation in beide Richtungen erfolgreich getestet. Direktlinks auf verborgene/gelöschte Datensätze, fehlende Zielseiten-IDs, mehrere Instanzen und Cache-Grenzfälle sind noch gesondert zu prüfen; die Prüfungen zur Zeitsteuerung und zum Gruppenzugriff in 1.3.0 sind unten dokumentiert.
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
| Bilder fehlen | Dateireferenzen, Zugriffsrechte und TYPO3-Bildverarbeitung. |
| Richtext wird unerwartet dargestellt | Rich-Text-Editor und wirksame TypoScript-Konfiguration. |
| Filter gehen beim Wechsel zurück zur Übersicht verloren | Bekannte Einschränkung; Verbesserung für eine spätere Version geplant. |
| Rücklink der eigenständigen Detailansicht erzeugt `RequiredArgumentMissingException` | **Sites → Settings → Employee Directory → Page linking → Page for employee list** prüfen und die tatsächliche Seiten-ID der eigenständigen Liste eintragen. Der Standardwert `0` ist für diese Konstellation ungeeignet. |

### Teststand der veröffentlichten Version 1.1.0

* **TYPO3 14.3.6, Composer, Mittwald (06.–07.11.2026):** Die lokale Entwicklungsfassung wurde per SSH/SCP in ein separates Staging-Verzeichnis übertragen und anschließend in der Testinstallation eingespielt. Die zuvor aktive Extension wurde gesichert; ein Verzeichnisvergleich bestätigte nach der Übernahme die Übereinstimmung mit dem Staging-Stand.
* Der geänderte `EmployeeController.php` bestand die PHP-Syntaxprüfung. `EmployeeList.xml`, `locallang.xlf` und `de.locallang.xlf` bestanden die XML-Syntaxprüfung. Diese Prüfungen ersetzen keine funktionalen Tests.
* Der neue FlexForm-Reiter **Darstellung** wurde im Backend mit deutscher Beschriftung und der Auswahl zwischen **Standardansicht** und **Nach Abteilungen gruppiert** geprüft. Die Reiter **Card-Inhalte** und **Bilder** blieben vorhanden.
* Die nach Abteilungen gruppierte Mitarbeiterliste wurde im Bootstrap-Modus mit mehreren Abteilungen, ein- und zweispaltigen Card-Reihen sowie in schmaler Darstellung visuell überprüft. Das Ausblenden der Abteilungsangabe innerhalb der Cards wurde über die vorhandene Plugin-Einstellung getestet.
* **Kombinierte Filterung geprüft:** Die Namenssuche `Dauer` zusammen mit der Funktion `Unfallchirurg` lieferte ausschließlich **Dr. med. Manfred Dauerbruch** unter der Abteilungsüberschrift **Unfallchirurgie**. Auch die Anpassung des A–Z-Filters war sichtbar. Dies belegt die geprüfte Kombination, nicht sämtliche denkbaren Filterkombinationen.
* Bei einem früheren Test war nach dem Einspielen neuer Extension-Dateien ein Datenbankschema-Abgleich erforderlich (`hidden`-Felder für Abteilungen und Funktionen). Anschließend waren Datensätze und Frontend-Ausgabe wieder erreichbar.
* **TYPO3 14.3.7, Classic Mode, ALL-INKL / as-sura.de (07.11.2026):** Das veröffentlichte Release **1.1.0** wurde über den Extension Manager aus dem TER von Version 1.0.1 aus aktualisiert. Die Erfolgsmeldung erschien ohne Fehler; im Backend wurden die drei FlexForm-Reiter und die Darstellungswahl geprüft.
* **Frontend-Prüfungen auf as-sura.de:** Die nach Abteilungen gruppierte Liste zeigte die Mitarbeiter in den erwarteten Gruppen und mit korrekten Cards. Ausgewählte Such- und Filterfälle, die Anzeige ohne Suchtreffer sowie die Darstellung eines eigens angelegten Mitarbeiters **ohne Abteilung** wurden geprüft. Die Gruppe **„Ohne Abteilung“** erschien nach den regulären Abteilungen; auch die Card mit Platzhalterbild wurde angezeigt.
* **Noch ausstehend:** systematische Regression sämtlicher Filter- und Anzeigeoptionen, Sprachvarianten, Cache- und Routing-Grenzfälle sowie eine vollständige Neuinstallation der veröffentlichten 1.1.0. Die erfolgreichen Einzeltests sind keine vollständige Abnahme.

## Tests und Veröffentlichung der Version 1.2.0 (11.11.2026)

* **TYPO3 14.3.6, Composer, Mittwald:** Die optionale Abteilungsauswahl wurde mit den Abteilungen aus der konfigurierten Datensatzablage befüllt und erfolgreich gespeichert. Die gewählte Reihenfolge wurde in der gruppierten Frontend-Liste geprüft. Nicht ausgewählte Abteilungen folgten alphabetisch; Mitarbeiter ohne Abteilung blieben am Ende.
* Die Listenkonfiguration wurde mit deutschen und englischen Backend-Beschriftungen getestet, einschließlich der neuen Hinweise zu den drei FlexForm-Reitern und zur Abteilungssortierung.
* **Darstellung:** Die Ausrichtung der „Mehr erfahren“-Buttons am unteren Rand der Cards wurde im Standalone-Modus auf Mittwald nach einer CSS-Anpassung visuell geprüft.
* **Release:** Der Commit `4fca60b` wurde auf GitHub veröffentlicht, das Tag `v1.2.0` gesetzt und Version 1.2.0 im TER als stabile aktuelle Version bereitgestellt.
* **TYPO3 14.3.7, Classic Mode, ALL-INKL / as-sura.de:** Nach dem Update auf 1.2.0 trat beim Bearbeiten des Plugins zunächst ein Konstruktorfehler im `DepartmentItemsProvider` auf. Nach **Admin Tools → Maintenance → Flush TYPO3 and PHP Cache** ließ sich das Plugin wieder bearbeiten.
* **Weiterhin offen:** ein systematischer Regressionstest aller Ansichten, Filterkombinationen, Sprachvarianten, Routing- und Cache-Grenzfälle. Die erfolgreichen Einzeltests ersetzen keine vollständige Abnahme.

## Tests der Version 1.3.0 (16.–18.11.2026)

* **TYPO3 14.3.6, Composer, Mittwald:** Entwicklungsfassung eingespielt, vier geänderte PHP-Dateien auf Syntax geprüft und sechs neue Datenbankfelder ergänzt.
* Abteilungsbeschreibung als Unterzeile und Absatz sowie optionalen Abteilungslink im Frontend geprüft.
* **Darstellung:** Standalone- und Bootstrap-CSS jeweils mit und ohne Abteilungsgruppierung auf Desktop und bei 390 Pixeln geprüft. Pfeilsymbol und Tastaturfokus des Abteilungslinks in beiden Varianten kontrolliert.
* **Zeitsteuerung:** Ein zukünftiger Veröffentlichungsbeginn wurde beim kombinierten Plugin und bei getrennten LIST-/SHOW-Plugins geprüft; der Mitarbeiter war nicht gelistet und der Detailaufruf lieferte 404. Ein abgelaufenes Veröffentlichungsende wurde beim kombinierten Plugin geprüft.
* **Frontend-Zugriff:** Ein einer Frontend-Benutzergruppe zugeordneter Mitarbeiter war ohne Anmeldung nicht sichtbar (LIST und SHOW); nach Anmeldung als Mitglied der berechtigten Gruppe war er erreichbar.
* **Testumfang:** Die Prüfungen beziehen sich auf die Entwicklungsfassung. Eine erneute Installation des veröffentlichten Pakets, vollständige Regression, Cache-Grenzfälle und weitere Zugriffskombinationen (z. B. Anmeldung mit einer nicht berechtigten Gruppe) sind noch nicht dokumentiert.

## Tests der Version 1.4.0 (21.11.2026)

* **TYPO3 14.3.6, Composer, Mittwald:** Die neue FlexForm-Option wurde im Backend geprüft. Die deutsche Beschriftung und Beschreibung wurden nach erneuter Übertragung der Sprachdatei und Leeren des TYPO3-Caches korrekt angezeigt.
* **Standalone-Modus:** Bei aktiviertem Schalter erschien ein durchgehendes Kartenraster ohne Abteilungsüberschriften, Beschreibungen und Links. Die konfigurierte Abteilungsreihenfolge blieb erhalten. Nach Deaktivierung wurden die bisherigen Gruppen einschließlich Beschreibung und Link wieder angezeigt.
* **Bootstrap-Modus:** Die Darstellung ohne Abteilungsüberschriften wurde mit getrennten LIST-/SHOW-Plugins visuell geprüft. Auch die Sprachdateien wurden überprüft.
* **Prüfumfang:** Der geänderte Controller bestand die PHP-Syntaxprüfung; `git diff --check` ergab keine Beanstandungen. Eine vollständige Regression und eine Neuinstallation des veröffentlichten Release-Pakets wurden nicht durchgeführt.

## Testhistorie und weitere Prüfpunkte

Die folgenden Punkte dokumentieren teils frühere Tests von 1.0.x und teils Prüfungen der veröffentlichten 1.1.0. **Frühere Tests sind nicht automatisch als erneute Abnahme von 1.1.0 zu verstehen.**

* Installation aus dem öffentlichen GitHub-VCS-Repository in einem **unabhängigen TYPO3-14.3.10-Projekt mit Composer/DDEV** (23.10.2026).
* Composer-Abhängigkeiten und TYPO3-Datenbankschema in diesem Projekt geprüft.
* Site Set und Auswahl zwischen eigenständigem und Bootstrap-Stylesheet ohne Demo-TypoScript getestet.
* Abteilung, Funktion und Mitarbeiter in einer neuen Datensatzablage angelegt.
* Liste, Detailansicht, Bilder, Platzhalter, Richtext, Suche, Filter, Zurücksetzen und Anzeige bei fehlenden Suchergebnissen im frischen Projekt getestet.
* Einzelne Schalter für Karteninhalte und Bilder sowie Site-Set-Filter und Beschriftungen getestet.
* Navigation LIST → SHOW → LIST einschließlich erneuten Durchlaufens mit beiden konfigurierten Seiten-IDs geprüft.
* Deutsche Frontend-Beschriftungen in der frischen Installation überprüft.
* ZIP-Upload und manuelle Aktivierung im Classic Mode unter TYPO3 14.3.7 erfolgreich getestet (14.10.2026).
* Sämtliche Funktionen bei **ausdrücklich aktiviertem Seiten-Cache** und weitere Cache-Grenzfälle prüfen.
* Direktlinks auf verborgene/gelöschte Mitarbeiter, fehlende Seiten-ID-Konfiguration und mehrere Plugin-Instanzen testen.
* Englische Bedienoberfläche ausdrücklich testen sowie zusätzliche Fälle der Datensatzsichtbarkeit prüfen.
* Vollständige Erstinstallation im Classic Mode einschließlich Schema-Abgleich, neuer Datensätze und aller Funktionen testen.
* Screenshots bei Bedarf auf den veröffentlichten Funktionsstand aktualisieren.
* **1.1.0 – geprüft:** Gruppierung nach Abteilungen, neue Reiteranordnung mit deutscher Beschriftung, Bootstrap-Layout und ausgewählte Filterkombinationen (Mittwald); außerdem TER-Update, Backend-Darstellungswahl, gruppierte Frontend-Liste, leere Suchergebnisse und Mitarbeiter ohne Abteilung (as-sura.de).
* **1.1.0 – noch offen:** vollständige Prüfung beider Ansichten mit allen Filterkombinationen, Sprachvarianten, mehreren Plugin-Instanzen, Cache-Grenzfällen und vollständiger Neuinstallation des Release-Pakets.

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