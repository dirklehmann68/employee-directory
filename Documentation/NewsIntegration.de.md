# News-Integration in Employee Directory 1.6.0

[Zurück zur deutschen README](../README.de.md)

## Ziel und Voraussetzungen

Dieses projektbezogene Beispiel zeigt, wie die Extension News (`georgringer/news`) innerhalb einer regulären SHOW-Ansicht mit Seiteninhalten verwendet werden kann. News ist keine Abhängigkeit von Employee Directory. Voraussetzung sind eine funktionierende News-Installation, getrennte LIST- und SHOW-Plugins, korrekt konfigurierte Seitenverknüpfungen und eine geeignete Rendering-Konfiguration. Die Anleitung basiert auf der getesteten DDEV-Konfiguration; sie ist keine allgemeine Kompatibilitätszusage für alle News-Versionen.

## 1. Seiten und News konfigurieren

* Eine Quellseite mit einem News-Plugin für Liste und Detail einrichten (bzw. die kombinierte Ausgabe entsprechend der installierten News-Version konfigurieren).
* News-Datensatzablage und gegebenenfalls Kategorien sowie Paginierung einstellen.
* News-Detailseite und Rücksprungseite auf die Employee-Directory-SHOW-Seite setzen. Im Beispiel hat diese die UID **4**.
* Die Quellseite im Mitarbeiterdatensatz auswählen und „Seiteninhalte verwenden“ aktivieren.
* Die im Beispiel verwendete News-Zielseitenermittlung lautet `flexform, siteSettings, categories, default`. Abweichende Einstellungen erfordern eine Anpassung der Bedingung im Item-Partial.

Die UID 4 ist in TypoScript, Item.html und Detail.html anzupassen. Die Zuordnung von News zu Mitarbeitern erfolgt über die News-Konfiguration der Quellseite, nicht automatisch durch Employee Directory.

## 2. Template-Overrides anlegen

Die folgenden Dateien aus der **installierten** News-Version in die projektspezifische Struktur kopieren. Keine Vendor-Dateien bearbeiten.

```text
public/fileadmin/employee-directory/news/
├── Partials/List/Item.html
├── Partials/List/Pagination.html
└── Templates/News/Detail.html
```

Die Pfade beziehen sich auf das öffentliche Webverzeichnis. Bei anderer Projektstruktur entsprechend anpassen. Die Priorität 100 muss gegenüber anderen Overrides wirksam sein.

## 3. TypoScript ergänzen

Den folgenden Block in das aktive Projekt-TypoScript aufnehmen. Das PAGE-Objekt der Testinstallation ist bewusst nicht enthalten: Das bestehende Seitenrendering bleibt unverändert. Die Template-Overrides sind auf die SHOW-Seite begrenzt.

```typoscript
# Employee Directory – News integration
[page["uid"] == 4]
plugin.tx_news.view.partialRootPaths.100 = fileadmin/employee-directory/news/Partials/
plugin.tx_news.view.templateRootPaths.100 = fileadmin/employee-directory/news/Templates/
[END]

# Employee Directory news parameter whitelist
lib.employeeDirectoryNewsLinkParams = COA
lib.employeeDirectoryNewsLinkParams {
    if {
        value = 0
        isGreaterThan.cObject =< lib.employeeDirectoryValidatedEmployee
    }

    10 = TEXT
    10.value = &tx_employeedirectory_employeedetail[action]=show&tx_employeedirectory_employeedetail[controller]=Employee

    20 = TEXT
    20 {
        cObject =< lib.employeeDirectoryValidatedEmployee
        wrap = &tx_employeedirectory_employeedetail[employee]=|
    }
}

# Preserve the news pagination context
lib.employeeDirectoryNewsLinkParams.30 = TEXT
lib.employeeDirectoryNewsLinkParams.30 {
    if {
        value = 1
        isGreaterThan.cObject =< lib.employeeDirectoryValidatedCurrentPage
    }
    cObject =< lib.employeeDirectoryValidatedCurrentPage
    wrap = &tx_news_pi1[currentPage]=|
}

# Employee Directory pagination context
lib.employeeDirectoryPaginationEmployee = TEXT
lib.employeeDirectoryPaginationEmployee {
    cObject =< lib.employeeDirectoryValidatedEmployee
}

lib.employeeDirectoryPaginationNews = TEXT
lib.employeeDirectoryPaginationNews {
    cObject =< lib.employeeDirectoryValidatedNews
}

# Employee Directory query parameter validation
lib.employeeDirectoryPositiveIntegerFormat {
    replacement {
        10 {
            search = /\A(?![1-9][0-9]{0,9}\z)[\s\S]*\z/
            replace = 0
            useRegExp = 1
        }
    }
}

lib.employeeDirectoryValidatedEmployee = TEXT
lib.employeeDirectoryValidatedEmployee {
    data = request:queryParams|tx_employeedirectory_employeedetail|employee

    stdWrap < lib.employeeDirectoryPositiveIntegerFormat

    if {
        isTrue < lib.employeeDirectoryPositiveIntegerFormat
        isTrue.data = request:queryParams|tx_employeedirectory_employeedetail|employee

        value = 4294967296

        isLessThan < lib.employeeDirectoryPositiveIntegerFormat
        isLessThan.data = request:queryParams|tx_employeedirectory_employeedetail|employee
    }

    intval = 1
}

lib.employeeDirectoryValidatedNews < lib.employeeDirectoryValidatedEmployee
lib.employeeDirectoryValidatedNews {
    data = request:queryParams|tx_news_pi1|news
    if.isTrue.data = request:queryParams|tx_news_pi1|news
    if.isLessThan.data = request:queryParams|tx_news_pi1|news
}

lib.employeeDirectoryValidatedCurrentPage < lib.employeeDirectoryValidatedEmployee
lib.employeeDirectoryValidatedCurrentPage {
    data = request:queryParams|tx_news_pi1|currentPage
    if.isTrue.data = request:queryParams|tx_news_pi1|currentPage
    if.isLessThan.data = request:queryParams|tx_news_pi1|currentPage
    if.value = 2147483648
}
```

Die Validierung akzeptiert positive dezimale Ganzzahlen ohne führende Null mit maximal zehn Stellen; Mitarbeiter- und News-UIDs müssen kleiner als 4294967296, die Paginierungsseite kleiner als 2147483648 sein. Ungültige Werte werden nicht als gültige IDs weitergereicht. Die Prüfung ersetzt keine Datensatz-Zugriffsprüfung. Es wird keine pauschale Übernahme aller Query-Parameter verwendet.

## 4. Item.html anpassen

Vor dem Artikel-Markup die folgende Initialisierung ergänzen:

```html
<f:variable name="edNewsLinkConfiguration" value="{}" />
<f:if condition="{newsItem.type} == 0 && {settings.detailPid} == 4 && {settings.detailPidDetermination} == 'flexform, siteSettings, categories, default'">
    <f:variable name="edNewsLinkConfiguration" value="{'additionalParams.': {append: '< lib.employeeDirectoryNewsLinkParams'}}" />
</f:if>
```

An den vier vorhandenen `n:link`-Aufrufen für Titel, Vorschaubild, Ersatzbild und Mehr-Link jeweils das Attribut `configuration="{edNewsLinkConfiguration}"` ergänzen. Beispiel:

```html
<n:link newsItem="{newsItem}" settings="{settings}" configuration="{edNewsLinkConfiguration}" title="{newsItem.title}" itemprop="url">
    <span itemprop="headline">{newsItem.title}</span>
</n:link>
```

Die Bedingung beschränkt die Ergänzung auf normale News-Datensätze (Typ 0) mit der vorgesehenen Zielseitenkonfiguration. Externe und interne Linktypen werden nicht pauschal umgeschrieben.

## 5. Pagination.html anpassen

Am Anfang des Partials ergänzen:

```html
<f:variable name="edEmployeeUid" value="{f:cObject(typoscriptObjectPath: 'lib.employeeDirectoryPaginationEmployee')}" />
<f:variable name="edNewsUid" value="{f:cObject(typoscriptObjectPath: 'lib.employeeDirectoryPaginationNews')}" />

<f:variable name="edPaginationParams" value="{}" />
<f:if condition="{edEmployeeUid} > 0">
    <f:then>
        <f:if condition="{edNewsUid} > 0">
            <f:then>
                <f:variable name="edPaginationParams" value="{tx_employeedirectory_employeedetail: {action: 'show', controller: 'Employee', employee: edEmployeeUid}, tx_news_pi1: {news: edNewsUid}}" />
            </f:then>
            <f:else>
                <f:variable name="edPaginationParams" value="{tx_employeedirectory_employeedetail: {action: 'show', controller: 'Employee', employee: edEmployeeUid}}" />
            </f:else>
        </f:if>
    </f:then>
    <f:else>
        <f:if condition="{edNewsUid} > 0">
            <f:then>
                <f:variable name="edPaginationParams" value="{tx_news_pi1: {news: edNewsUid}}" />
            </f:then>
        </f:if>
    </f:else>
</f:if>
```

Bei den vorhandenen `f:uri.action`-Aufrufen für vorherige, nummerierte und nächste Seiten `additionalParams:edPaginationParams` ergänzen. Falls erste/letzte Seite im verwendeten Template aktiv sind, auch dort ergänzen.

```html
<a href="{f:uri.action(action:actionName, arguments:{currentPage: page},additionalParams:edPaginationParams)}">{page}</a>
```

Die neue Seitennummer wird durch den jeweiligen Paginierungslink bestimmt; Mitarbeiter- und gegebenenfalls News-ID bleiben erhalten.

## 6. Detail.html anpassen

Unmittelbar vor dem vorhandenen Rücksprungblock ergänzen:

```html
		<f:variable name="edBackParams" value="{}" />
		<f:if condition="{settings.backPid} == 4">
			<f:variable name="edEmployeeUid" value="{f:cObject(typoscriptObjectPath: 'lib.employeeDirectoryValidatedEmployee')}" />
			<f:variable name="edCurrentPage" value="{f:cObject(typoscriptObjectPath: 'lib.employeeDirectoryValidatedCurrentPage')}" />
			<f:if condition="{edEmployeeUid} > 0">
				<f:variable name="edBackParams" value="{tx_employeedirectory_employeedetail: {action: 'show', controller: 'Employee', employee: edEmployeeUid}}" />
				<f:if condition="{edCurrentPage} > 1">
					<f:variable name="edBackParams" value="{tx_employeedirectory_employeedetail: {action: 'show', controller: 'Employee', employee: edEmployeeUid}, tx_news_pi1: {currentPage: edCurrentPage}}" />
				</f:if>
			</f:if>
		</f:if>
```

Im vorhandenen Rücksprunglink die zusätzlichen Parameter ergänzen:

```html
<f:link.page pageUid="{settings.backPid}" additionalParams="{edBackParams}">
    <f:translate key="back-link" />
</f:link.page>
```

Der Rücksprung übernimmt den Mitarbeiterkontext und bei einer Seitennummer größer als 1 die bisherige Paginierungsseite. Die News-ID wird bewusst nicht übernommen, damit die Nachrichtenliste wieder angezeigt werden kann. Ohne passende Rücksprungseite oder gültige Mitarbeiter-ID bleibt die zusätzliche Parameterliste leer.

## 7. Funktionsprüfung

Nach dem Leeren der TYPO3-Caches folgende Punkte in der eigenen Installation prüfen:

- Mitarbeiterprofil mit eingebundener Nachrichtenliste öffnen.
- Titel, Bild und Mehr-Link einer Nachricht prüfen.
- Nachrichtenliste auf einer weiteren Paginierungsseite öffnen und eine Nachricht auswählen.
- Rücksprung zur Nachrichtenliste im selben Mitarbeiterprofil und auf der bisherigen Paginierungsseite prüfen.
- Normale News-Seiten außerhalb der SHOW-Seite kontrollieren.
- Ungültige oder fehlende Parameter sowie Zugriffsrechte und Sprachversionen prüfen.
- Bei Verwendung von Route Enhancern prüfen, ob die benötigten Parameter im Request verfügbar sind und Links korrekt erzeugt werden.

## Grenzen

Die Beispielkonfiguration verwendet den Namespace `tx_employeedirectory_employeedetail` des eigenständigen SHOW-Plugins und `tx_news_pi1` von News. Sie ist nicht unverändert für das kombinierte Employee-Directory-Plugin vorgesehen. Die Zielseitenermittlung und Template-Struktur können sich zwischen News-Versionen unterscheiden. Weitere News-Navigationslinks (etwa vorheriger/nächster Beitrag oder verwandte Nachrichten) sind in diesem Beispiel nicht um den Mitarbeiterkontext erweitert. News kann eigene Seitentitel und SEO-Metadaten erzeugen; deren Zusammenspiel ist gesondert zu prüfen. Die numerische Parametervalidierung stellt keine Berechtigungsprüfung dar. Eine allgemeine Kompatibilität mit Drittanbieter-Plugins wird nicht zugesichert.
