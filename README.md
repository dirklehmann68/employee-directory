# Employee Directory for TYPO3

[English](README.md) | [Deutsch](README.de.md)

A TYPO3 extension for managing employee profiles and displaying a searchable, filterable employee directory.

> **Project status:** Version **1.5.2** introduces extended multilingual
> support, language-specific alphabetical navigation, locale-aware sorting,
> improved last-name searching, and consistent department ordering.
> The development build has been successfully tested in Composer and
> Classic Mode installations, including multilingual configurations
> and TYPO3 workspaces.

## Features

* Employee profiles with name, title, photo, contact details, location, office hours, and rich-text description.
* Separate department and job-function records.
* Three plugin variants: combined employee directory (LIST + SHOW), standalone employee list (LIST), and standalone employee detail view (SHOW).
* Optional individual TYPO3 detail pages, configurable separately for each employee translation.
* Case-insensitive and accent-insensitive last-name search with support for common alternative spellings.
* Department and job-function filters containing only options assigned to available employees.
* Language-specific alphabetical navigation with dynamic extensions for additional initial characters.
* Locale-aware sorting of employees, departments, and job functions.
* Standard card grid or department grouping, with optional custom department order, department descriptions and links, and a continuous grid without department headings.
* Localization of employee records, including first and last names, departments, and job functions.
* Scheduled publication and frontend user-group access restrictions.
* Configurable filters, card content, photos, placeholders, and frontend labels.
* TYPO3 Site Set integration with standalone or Bootstrap-oriented CSS.
* Twelve supported languages: English, German, Russian, Low German, French, Dutch, Italian, Spanish, Danish, Polish, Swedish, and Czech.

### What's new in version 1.5.2

Version 1.5.2 focuses on multilingual employee directories,
language-specific navigation, and consistent department ordering.

- Eight additional interface languages: French, Dutch, Italian,
  Spanish, Danish, Polish, Swedish, and Czech.
- Independently localizable employee first and last names.
- Language-specific alphabets, including the complete Czech
  alphabet with 42 letters.
- Dynamic alphabet extensions for foreign letters, numbers,
  and special characters.
- Locale-aware sorting of employees, departments, and job functions.
- Case-insensitive and accent-insensitive last-name search,
  including common alternative spellings.
- Preservation of active alphabetical filters when combined
  filters return no matching employees.
- Localized department labels in plugin configuration.
- Consistent custom department ordering across language versions.
- Upgrade wizard for migrating existing department-order settings,
  including localized plugin configurations and workspace versions.

No database schema changes are required when updating
from version 1.5.1.

See the [CHANGELOG](CHANGELOG.md) for further details.

### What's new in version 1.5.1

Version 1.5.1 is a bugfix release that improves cache
invalidation for multilingual records.

- Changes to existing translations of job functions and
  departments are automatically reflected in the frontend.
- Newly created translations are also reflected without
  manually clearing the frontend cache.
- The fixes apply to LIST and SHOW views, including filters.
- No database schema changes or additional configuration
  settings are required.

### What's new in version 1.5.0

* Localization of employee, department, and job-function records using TYPO3's translation workflow.
* Optional individual TYPO3 detail pages, configurable separately for each employee translation.
* Improved handling of cached lists at scheduled employee publication start and end times.
* Russian interface translations and corrected XLIFF namespaces across the language files.

## Preview

[![Employee directory preview with search filters and employee cards](Documentation/Images/employee-preview.png)](Documentation/Images/employee-preview.png)

## Requirements

* TYPO3 **14.3 or later, but below 15.0** (as specified by the Composer version constraints).
* PHP and database versions compatible with the TYPO3 installation.
* PHP Intl extension (`ext-intl`) for locale-aware sorting and Unicode normalization. This is already a requirement of TYPO3 Core.
* TYPO3 Core, Extbase, and Fluid (`typo3/cms-core`, `typo3/cms-extbase`, `typo3/cms-fluid`).
* A configured TYPO3 site with file storage and working image processing.

## Installation

### Composer installation (preferred method)

The Composer package name is `dirk-lehmann/employee-directory`; the TYPO3 extension key is `employee_directory`.

To install the latest compatible stable version, run the following command from the TYPO3 project root:

```bash
composer require dirk-lehmann/employee-directory
```

When using DDEV, prefix the command with `ddev`. After installation, run the TYPO3 extension/database setup, for example with DDEV:

```bash
ddev exec vendor/bin/typo3 extension:setup
```

**Successfully tested installation via GitHub VCS (TYPO3 14.3.10, DDEV, 23 October 2026):** Register the public Git repository and install the development version from the TYPO3 project root:

```bash
composer config repositories.employee-directory vcs https://github.com/dirklehmann68/employee-directory
composer require "dirk-lehmann/employee-directory:@dev"
```

When using DDEV, prefix both commands with `ddev`. Then run the extension/database setup described above.

This GitHub installation method was verified in a fresh Composer project. **It describes the development workflow tested at that time; regular Composer installation is preferable for published versions.**

**Alternative: local source checkout.** Register the checkout as a Composer path repository in the **main TYPO3 project's** `composer.json` (adjust the path for your environment):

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

Then run from the TYPO3 project root:

```bash
composer require dirk-lehmann/employee-directory:@dev
```

`@dev` refers to the current development version, both for GitHub VCS and local path repositories. It is not a recommendation for production deployments. Once a tagged release is available through a Composer repository, use its regular version constraint instead. **The `@dev` commands above are intended for development installations.**

After installation, synchronize the database schema using `extension:setup` or the TYPO3 backend tools. Adding the Composer package alone does not guarantee that all database tables have been created. The fresh DDEV test subsequently confirmed that the schema was up to date.

### Installation without Composer (Classic Mode) – ZIP upload successfully tested

**Original ZIP installation test:** TYPO3 14.3.7, Classic Mode on ALL-INKL, `employee_directory` version 1.0.0 (14 October 2026). **Additional update test:** On 7 November 2026, an existing version 1.0.1 installation on as-sura.de was successfully updated to **1.1.0** directly from TER through the TYPO3 Extension Manager.

1. Create a ZIP file with `composer.json`, `Classes/`, `Configuration/`, and `Resources/` **at the archive root**, not inside an additional `employee_directory/` folder.
2. In the TYPO3 backend, under **System → Settings → Extension Configuration → extensionmanager**, disable **“Install extensions automatically after download from TER or file upload”** (`automaticInstallation`) if needed, and save the setting.
3. In **System → Extensions**, choose **Upload Extension**, select `employee_directory.zip`, and upload it.
4. Check the success message and the **Employee Directory** entry (`employee_directory`, version 1.0.0) in the extension list.
5. Activate the extension manually using the **A/D** column. Then verify the setup and database schema as needed.

**Observation in this test environment:** With `automaticInstallation = 1`, ZIP uploads of both `employee_directory` and the official `container` extension failed with `Extension … is not available`; afterward, `typo3conf/ext/` was empty again. After automatic installation was disabled, both ZIP files uploaded successfully and appeared in the extension list. The manually activated `employee_directory` again displayed two existing employee cards in the frontend.

Manual installation via FTP was also tested successfully. The original ZIP upload test used version 1.0.0. **New:** Updating an existing Classic Mode installation from 1.0.1 to **1.1.0 directly through the TYPO3 Extension Manager / TER** succeeded without errors. A SQL export and a local webspace backup were created before updating. This confirms a successful update, not a complete fresh installation of version 1.1.0 from TER.

## Updating to version 1.5.2

No database schema changes are required when updating
from version 1.5.1 to 1.5.2.

1. Back up the extension files and the database.
2. Update the extension using the installation method
   appropriate to your project.
3. Flush TYPO3 and PHP caches.
4. Check whether the department-order upgrade wizard
   is available and execute it if required.
5. Verify existing plugin configurations, department ordering,
   alphabetical navigation, search, filters, and detail views
   in the configured languages.

### Department-order upgrade wizard

Version 1.5.2 introduces an upgrade wizard that migrates
translated department UIDs stored in existing plugin
configurations to their original record UIDs.

The migration preserves the configured department order
and unrelated FlexForm settings.

Run the wizard, if required, before editing and saving
existing plugin configurations.

#### TYPO3 backend (Composer and Classic Mode)

Navigate to:

**System → Upgrade → Upgrade Wizard**

Look for:

**Employee Directory: Migrate department order**

Execute the wizard if it is listed as pending.

#### Command-line interface (Composer)

From the TYPO3 project root, check the available upgrade wizards:

```bash
vendor/bin/typo3 upgrade:list
```

If the Employee Directory wizard is listed, execute:

```bash
vendor/bin/typo3 upgrade:run employeeDirectory_departmentOrder
```

When using DDEV, prefix these commands with `ddev exec`.

#### Migration behavior

- Existing original department UIDs are retained.
- Translated department UIDs are replaced with original UIDs.
- The configured department order is preserved.
- Duplicate department references are removed.
- Unknown department UIDs are retained.
- Empty or invalid department-order values remain unchanged.
- Localized plugin configurations and workspace versions
  are included in the migration.
- Workspace records are not automatically published.

The wizard is only required when existing plugin configurations
need migration. No manual database changes are necessary.

The migration was successfully tested in Composer and Classic
Mode installations, including localized plugin configurations
and TYPO3 workspaces.

When updating from a version earlier than 1.5.1, also review
the update instructions for the intervening versions.

## Updating to version 1.5.0

1. Back up files and the database.
2. Update the extension using the installation method appropriate to your project.
3. In **Admin Tools → Maintenance → Analyze Database Structure**, review and apply the required schema changes, including localization fields and indexes and the individual detail-page field.
4. Flush TYPO3 caches.
5. Verify existing employee records, filters, detail links, and any configured language versions.

An update from 1.4.0 to the 1.5.0 development build was successfully tested in TYPO3 14.3.12 with Composer/DDEV. Test the update in a staging environment before deploying to production.

## Updating to version 1.4.0

Back up files and the database before updating, then flush TYPO3 caches. The new display option requires no database schema changes. The switch is disabled by default, so existing department-grouped layouts remain unchanged.

## Updating to version 1.3.0

Back up files and the database before updating. After the update, synchronize the database schema using the TYPO3 maintenance tools or `vendor/bin/typo3 extension:setup` (Composer), and flush TYPO3 and PHP caches. The new fields concern department information and employee access. Verify LIST, SHOW, and the selected CSS mode afterward.

## Updating to version 1.2.0

After updating from an earlier version to **1.2.0**,
the TYPO3 and PHP caches must be fully cleared:

**Admin Tools → Maintenance → Flush TYPO3 and PHP Cache**

This rebuilds the dependency injection container.
Otherwise, an error involving `DepartmentItemsProvider`
may occur when editing an Employee Directory plugin.

After clearing the caches, the plugin can be edited as usual.

## TYPO3 setup

1. Install and activate the extension.
2. Add the extension's Site Set (`dirk-lehmann/employee-directory`) to the dependencies of the relevant site. The set also includes the extension's CSS.
3. Create a page or sysfolder to store employee, department, and job-function records.
4. Create departments and job functions first, then create employee records and assign their relations.
5. Add the combined **Employee directory** plugin to a frontend page, or place the standalone **Employee list** and **Employee detail** plugins on separate pages.
6. Select the record storage location in the plugin settings. Related departments and job functions must also be accessible to the repository queries.
7. For separate LIST/SHOW plugins, configure **detailPageUid** (page containing the standalone detail plugin) and **listPageUid** (page containing the standalone list plugin) in the **Site Set settings**, under page linking. Both default to `0` and must be set to the respective page IDs for navigation between separate pages. These settings are not part of the list plugin's FlexForm.
8. Flush caches if necessary and verify the frontend output.

The Site Set imports `Configuration/TypoScript/setup.typoscript`. There is no longer a demo `setup.typoscript` in the extension root.

### Plugin variants

| Plugin | Purpose | Page linking |
| --- | --- | --- |
| **Employee directory** | Combined filterable list and detail view | The detail view is handled within the combined plugin. |
| **Employee list** | Standalone employee list | Set **Page for employee profiles** (`detailPageUid`) to the page containing **Employee detail**. |
| **Employee detail** | Standalone employee profile | Set **Page for employee list** (`listPageUid`) to the page containing **Employee list**. |

For navigation between separate LIST/SHOW pages, **both** page IDs must be set under **Sites → Settings → Employee Directory → Page linking**. In the fresh-installation test, leaving the list page ID at `0` caused the **Back to overview** link to call `EmployeeController->show` without the required `employee` argument. Setting the correct list page ID restored navigation. Correct configuration is therefore necessary; the extension does not yet handle a missing ID gracefully.

### Display and filter settings

The settings below were checked in the test environments described in this document. Department grouping was tested on Mittwald (TYPO3 14.3.6) and as-sura.de (TYPO3 14.3.7); the new 1.2.0 ordering control was tested on Mittwald:

* **Sites → Settings → Employee Directory → Filter:** Toggle name search, job-function filter, department filter, and alphabetical filter independently. If all three form filters are disabled, the Apply and Reset buttons disappear as well; the alphabetical filter is independent. Since version 1.5.2, alphabetical navigation adapts to the current frontend language and is dynamically extended when required.
* **Sites → Settings → Employee Directory → Appearance:** Switch between **Standalone CSS** and **Bootstrap CSS**. Only the selected stylesheet was loaded in the test.
* **Sites → Settings → Employee Directory:** Optionally override frontend labels. Empty overrides fall back to the translated defaults.
* **Content element → Plugin → Display (since version 1.1.0):** Under **Employee list display**, choose **Standard view** or **Grouped by department**. In grouped mode, department headings appear above the relevant cards. The alphabetical filter applies to employee last names, not department names.
* **Content element → Plugin → Display (since version 1.2.0):** When **Grouped by department** is selected, **Department order** lets editors choose and arrange departments from the configured record storage. Selected departments are displayed first in the chosen order; unselected departments follow in locale-aware alphabetical order. Groups without visible employees are not shown, and employees without an assigned department remain in the final group. Leaving the custom order empty preserves alphabetical department sorting. Since version 1.5.2, department labels are displayed in the plugin's language while original record UIDs are stored internally. This ensures consistent department ordering across language versions. This setting affects LIST only, not SHOW.
* **Content element → Plugin → Display (new in 1.4.0):** With **Grouped by department** selected, the **Hide department headings** switch becomes available. When enabled, department headings, descriptions, and links are omitted, and all employee cards appear in one continuous grid. The configured **Department order** is preserved. The switch is disabled by default and affects LIST only, not SHOW.
* **Content element → Plugin → Card content:** Toggle job function, department, phone, email, location, room, and office hours independently.
* **Content element → Plugin → Images:** Toggle employee photos and placeholders for missing photos. Disabling photo display also disables the placeholder.

The tested card-content and image toggles affect the **LIST view only**, not the fields in the **SHOW detail view**. The record storage starting point must be configured in the list plugin as described above.

### Department information (since version 1.3.0)

A department record can contain an optional description displayed as a subline or paragraph, and an optional link to further information. Both appear above the associated cards in the department-grouped LIST view; the standard list is unaffected. The link uses an arrow icon with a visible keyboard focus indicator.

## Human-readable URLs (Route Enhancer)

Without suitable routing configuration, TYPO3 may generate detail-view URLs containing Extbase query parameters. For readable employee URLs, configure a Route Enhancer in the **site configuration of the relevant website** (`config/sites/<site-identifier>/config.yaml`, depending on the project structure). **The extension does not install this configuration automatically.**

The following complete example contains two enhancers: one for the combined plugin on page **3**, and another for the standalone detail plugin on page **5**. **These page IDs are examples and must be adjusted to your installation.** If you use only the combined plugin, you need only the first enhancer.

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

**Important notes:**

* `limitToPages` restricts each enhancer to its corresponding plugin page. Without this restriction, the enhancers may interfere with each other; in our test, the separate detail page then failed to map the required `employee` action argument.
* `routeFieldName: slug` refers to the employee record's slug field, which must be populated correctly.
* For separate LIST/SHOW plugins, `detailPageUid` and `listPageUid` must also point to the corresponding pages in the **Site Set settings**.
* **Multiple TYPO3 sites:** In our test, employees stored under a different site could be listed via the configured Extbase starting point, while slug resolution through `PersistedAliasMapper` returned a 404. An employee stored within the demo site's page tree could be opened by slug. This is an observation from our installation, not a general conclusion for all TYPO3 configurations. If you encounter a 404, also check site ownership and record storage location.
* Each TYPO3 site requires its own suitable site configuration and correct `limitToPages` values. Flush TYPO3 caches after changes if needed.

## Usage

Visitors can search for employees by last name and filter by job function, department, or the first letter of the last name. When available, the **View profile** button opens the detail view or an individually linked TYPO3 page. In the regular SHOW detail view, the **Overview** button returns to the unfiltered employee list. Preserving search and filter selections when returning to the list is planned for a future version.

The **Hide record** toggle prevents an employee from appearing in the frontend. In an earlier test, the separate LIST and SHOW plugins were successfully checked with newly created records in a fresh TYPO3 14.3.10 Composer installation. Test results for the individual releases are summarized below.

The **View profile** button links to the individual TYPO3 detail page if one is linked in the employee record. No employee description is required in this case. If the linked page is unavailable, the button is not usable; there is no automatic fallback to the SHOW detail view. A hidden target page was tested in 1.5.0; deleted targets require further verification. If no individual detail page is configured, the button appears when an employee description is present and opens the regular SHOW detail view. With separate LIST/SHOW plugins, this view uses the configured detail page; the **Overview** button returns to the configured list page.

### Employee visibility and access (since version 1.3.0)

In the **Access** tab, editors can configure publication start, publication end, and frontend user groups in addition to hiding a record. Restrictions apply to LIST and SHOW. In the tested cases, inaccessible employees were excluded from the list and direct detail URLs returned a 404 response.

In the test installation, the frontend user group selector became visible only after at least one frontend user group had been created. The same behavior was observed in a TYPO3 core content element.

### Individual detail pages (since version 1.5.0)

In the employee record's **Detail view** tab, optionally select an individual TYPO3 page. This allows editors to build a custom profile using ordinary TYPO3 content elements instead of the regular SHOW view.

* With a valid individual page assigned, **View profile** opens that page, even without an employee description.
* With no individual page assigned, the regular SHOW view is used when an employee description is available.
* A hidden individual page does not trigger an automatic fallback to SHOW.

The individual page is responsible for its own content and navigation back to the directory.

## Languages and multilingual records

Employee Directory supports twelve languages as of version 1.5.2.

| Language | Locale |
| --- | --- |
| English | `en` |
| German | `de` |
| Low German | `nds_DE` |
| Russian | `ru` |
| French | `fr` |
| Dutch | `nl` |
| Italian | `it` |
| Spanish | `es` |
| Danish | `da` |
| Polish | `pl` |
| Swedish | `sv` |
| Czech | `cs` |

Low German is available for frontend labels. The other eleven
languages include frontend and backend interface translations.

Interface labels and database record translations are maintained
separately. Translating the interface does not automatically
translate employee records, departments, or job functions.

The locale identifiers above refer to the supplied translations.
Configure the appropriate site locales and language fallback
behavior in TYPO3.

### Setting up a multilingual directory

1. Configure the required languages and fallback behavior in the TYPO3 site configuration.
2. Translate the directory page and, when using separate plugins, the page containing the regular SHOW view. Ensure the translated pages and their plugin content elements are enabled.
3. Localize the record storage folder as appropriate for the TYPO3 backend workflow.
4. Translate employee, department, and job-function records using TYPO3's localization tools. Enable the translated records.
5. Keep employee relations assigned to the original department and job-function records. TYPO3 resolves their translations in the frontend.
6. Verify the list, filter options, detail views, and navigation in each language.

With the site configured to fall back to the default language, untranslated records can remain visible in their original language while interface labels follow the current frontend language. German-to-English localization and German fallback were verified in the 1.5.0 test installation.

### Localized employee names (since version 1.5.2)

Employee first and last names can be localized independently
using TYPO3's translation workflow.

Editors can retain synchronization with the original record
or enter a language-specific spelling of an employee's name.

The localized last name is used for:

- Display in LIST and SHOW views.
- Alphabetical filtering.
- Last-name searching.
- Locale-aware employee sorting.

This allows employee names to be displayed and searched using
the appropriate spelling or writing system for each language.

### Language-specific alphabets (since version 1.5.2)

The alphabetical navigation adapts to the locale of the
current frontend language.

| Language | Alphabet characteristics |
| --- | --- |
| Swedish | A–Z followed by Å, Ä and Ö |
| Danish | A–Z followed by Æ, Ø and Å |
| Polish | Polish alphabet with its language-specific letters |
| Czech | Complete alphabet with 42 letters, including CH between H and I |
| Spanish | Ñ between N and O |
| Russian | Cyrillic alphabet with 33 letters |
| Other supported languages | Standard A–Z navigation |

Initial characters are normalized where appropriate for the
current language. For example, Ä is assigned to A in German
but remains a separate letter in Swedish.

Initial characters that remain outside the standard alphabet
after normalization are added dynamically when required.

These additional characters may include foreign letters,
numbers, or special characters. A visual separator distinguishes
them from the standard alphabet in both CSS modes.

Active alphabetical selections remain accessible even when
combined search and filter criteria return no matching employees.

### Locale-aware sorting (since version 1.5.2)

Employee sorting uses the PHP Intl Collator and follows the
locale of the current frontend language.

Employees are sorted by last name, followed by first name.

Job functions, departments, and department groups are also
sorted according to the current locale. Natural numeric sorting
is supported for job-function and department titles.

Individually configured department priorities take precedence
over alphabetical department sorting.

### Tolerant last-name search (since version 1.5.2)

Last-name searching is case-insensitive and accent-insensitive.
Common alternative spellings are also supported.

| Employee last name | Example search terms |
| --- | --- |
| Ängström | Ängström, Angstrom, Aengstroem |
| Knatterbüx | Knatterbüx, Knatterbux, Knatterbuex |
| Ågaard | Ågaard, Agaard, Aagaard |
| Østergaard | Østergaard, Ostergaard, Oestergaard |
| Łukaszewicz | Łukaszewicz, Lukaszewicz |
| Żukowski | Żukowski, Zukowski |
| Černý | Černý, Cerny |
| Úlehla | Úlehla, Ulehla |

Partial last-name searches are supported as well.

Alphabetical filtering remains language-specific, whereas
last-name searching deliberately tolerates differences in
accents and common alternative spellings.

### Language-specific detail pages

The individual detail-page field can be configured independently in each employee translation. Editors are not required to create a custom page for every language.

| Employee language | Individual detail page | Result |
| --- | --- | --- |
| German | Assigned | Individual TYPO3 page |
| English | Empty | Regular SHOW view (with a description) |

The reverse configuration is also possible and was tested: a regular German SHOW view and an individual English detail page. For custom pages, configure and enable the appropriate page translations and verify the resulting links.

## Known limitations

* Pagination for large directories is not yet available.
* Multiple independently filterable plugin instances on the same page have not yet been tested.
* A Route Enhancer for human-readable URLs is not provided automatically; a complete configuration example appears above.
* Returning to the list does not preserve active filters.
* Additional direct-link, deleted-record, missing-target, multiple-instance and caching edge cases remain to be tested. Scheduled visibility and selected access restrictions have been tested as described below.
* A missing list page ID may cause a frontend exception when using the standalone detail view's back link. Configure both page IDs.
* ZIP upload and manual activation in Classic Mode were successfully tested on TYPO3 14.3.7 (version 1.0.0). A subsequent **TER update from 1.0.1 to 1.1.0** succeeded on the same TYPO3 version; a complete fresh 1.1.0 installation with all functional tests remains outstanding.

## Troubleshooting

| Problem | What to check |
| --- | --- |
| After updating to 1.2.0: `DepartmentItemsProvider::__construct()` / `Too few arguments` when editing the plugin | Run **Admin Tools → Maintenance → Flush TYPO3 and PHP Cache** to rebuild the dependency injection container. This resolved the error on as-sura.de (TYPO3 14.3.7). |
| ZIP upload reports `Extension employee_directory is not available` | In the tested TYPO3 14.3.7 Classic installation, disabling `automaticInstallation` under Extension Configuration → extensionmanager, uploading again, and manually activating the extension resolved the issue. This has not been established as a general solution for other installations. |
| Slug URL returns 404 | Check `limitToPages`, slug field, site configuration, and the site associated with the records. |
| No employees are shown | Check the plugin's record storage starting point, record visibility, and storage location. |
| Department or job function is missing from a filter | Check that it exists, is accessible, and is assigned to visible employees. |
| No CSS styling | Check Site Set dependencies and the selected CSS mode. Bootstrap itself must be included separately. In one test site, the Clear options for Constants and Setup in an additional TypoScript record prevented the extension stylesheet from loading; disabling both restored it. |
| Frontend user group selector is missing | Check whether at least one frontend user group exists. |
| Interface labels are translated but employee data remains in the default language | Check that the translated LIST and SHOW pages and their plugin content elements are enabled, that record translations exist and are enabled, and that site fallback settings are correct. |
| Images are missing | Check file references, permissions, and TYPO3 image processing. |
| Rich text renders unexpectedly | Check the rich-text editor and effective TypoScript configuration. |
| Filters are lost after returning to the overview | Known limitation; an improvement is planned for a future version. |
| Standalone detail back link triggers `RequiredArgumentMissingException` | Check **Sites → Settings → Employee Directory → Page linking → Page for employee list** and enter the actual page ID of the standalone list. The default `0` is unsuitable in this setup. |
| Custom department order is incorrect after updating to 1.5.2 | Check whether the upgrade wizard **Employee Directory: Migrate department order** is available and execute it if required. Verify the configured department order afterward. |
| Department-order upgrade wizard is not listed | The wizard is only displayed as pending when existing plugin configurations require migration. Ensure that the extension is active and the TYPO3 and PHP caches have been cleared. |
| Additional letters, numbers or special characters appear after the standard alphabet | This is intentional. Initial characters not covered by the current language's standard alphabet are added dynamically and visually separated. |
| An active alphabetical filter remains visible although no employees match | This is intentional. Since version 1.5.2, active alphabetical selections remain accessible even when combined filter criteria return no results. Adjust or reset the filters. |

## Test status and release history

### Version 1.5.2 – release testing (December 2026)

The development build was tested across three TYPO3 installations,
covering Composer and Classic Mode, multilingual configurations,
and TYPO3 workspaces.

| Environment | TYPO3 | Installation type | Test focus |
| --- | --- | --- | --- |
| Mittwald | 14.3.6 | Composer | Multilingual records, upgrade wizard, standalone and Bootstrap layouts |
| ALL-INKL (as-sura.de) | 14.3.7 | Classic Mode | Language-specific alphabets, sorting, filtering, backend configuration and upgrade wizard |
| Local DDEV | 14.3.12 | Composer | Workspace migration, publication, data integrity and final regression testing |

#### Functional testing

| Test area | Result |
| --- | --- |
| Localization of employee first and last names | Passed |
| Language-specific alphabetical filtering | Passed |
| Locale-aware employee sorting | Passed |
| Case-insensitive and accent-insensitive last-name search | Passed |
| Alternative spellings of accented characters | Passed |
| Combined name, alphabet, department and job-function filters | Passed |
| Dynamic alphabet extensions for foreign letters, numbers and special characters | Passed |
| Preservation of active alphabetical filters with no matching employees | Passed |
| Locale-aware sorting of departments and job functions | Passed |
| Natural numeric sorting of department titles | Passed |
| Localized department labels in plugin configuration | Passed |
| Custom department ordering across language versions | Passed |
| Continuous card grid with preserved department order | Passed |
| Employees without a department displayed last | Passed |
| Standalone and Bootstrap layouts | Passed |
| Responsive navigation, including light and dark mode | Passed |

#### Czech alphabet testing

All ten Czech alphabet test groups were completed successfully
on the multilingual Classic Mode installation.

| Test group | Result |
| --- | --- |
| Complete Czech alphabet with 42 letters | Passed |
| Correct position of the eight additional letters | Passed |
| Filtering by the eight additional letters | 8/8 |
| Filtering by previously supported special letters | 7/7 |
| Independent CH filter between H and I | 6/6 |
| Tolerant last-name search | 9/9 |
| Locale-aware employee sorting | Passed |
| German alphabet regression testing | 5/5 |
| Dynamic alphabet extensions | 6/6 |
| Responsive layouts down to 320 px | 7/7 |

All ten test groups passed without requiring further code corrections.

#### Upgrade wizard testing

The department-order upgrade wizard was verified in both
Composer and Classic Mode installations.

The tests covered:

- Detection of plugin configurations requiring migration.
- Conversion of translated department UIDs to original record UIDs.
- Preservation of the configured department order.
- Handling of mixed original and translated UIDs.
- Removal of duplicate department references.
- Preservation of unknown UIDs.
- Handling of empty and invalid department-order values.
- Preservation of unrelated FlexForm settings.
- Repeated execution without unnecessary changes.
- Migration of localized plugin configurations.
- Migration of workspace versions without modifying live records.
- Publication of migrated workspace records.
- Correct backend configuration and frontend output after migration.

The wizard was successfully executed using both the TYPO3
command-line interface and the backend Upgrade Wizard module.

#### Final DDEV regression testing (9 December 2026)

Test environment: DDEV 1.25.4, TYPO3 14.3.12, PHP 8.4.24 (CLI),
MariaDB 11.8, Composer, German and English.

| Test area | Result |
| --- | --- |
| German LIST and SHOW views | Passed |
| Tolerant last-name search, including a negative search case | 6/6 |
| Custom department ordering in both LIST plugin variants, with and without headings | Passed |
| English LIST and SHOW views | Passed |
| Link to an individual TYPO3 detail page | Passed |
| PHP syntax checks of the two updated PHP files | 2/2 |
| Composer validation (`--strict`) | Passed |
| Upgrade wizard registration | Passed (`DONE`) |
| Application-code file comparison against the development checkout | Passed |

The updated AlphabetService and the upgrade wizard with additional comments
were verified against their SHA256 checksums. Czech frontend tests were not
repeated in DDEV because only German and English are configured there.
Workspace migration had already been successfully tested in the same environment.

#### Test scope

No regressions were detected within the tested scenarios.

The results refer to the development build of version 1.5.2.
A fresh installation of the final published package and backup
restoration have not been tested.

The final application-code synchronization and regression testing in DDEV
were successfully completed on 9 December 2026.

### Version 1.5.1 – release testing (4 December 2026)

The cache fixes were verified in three existing production
TYPO3 installations across two different hosting providers
and different TYPO3 versions.

| Hosting | TYPO3 | PHP | Installation type | Language configuration | Passed |
| --- | --- | --- | --- | --- | ---: |
| Mittwald | 14.3.6 | 8.5 | Composer | Multilingual | 18/18 |
| ALL-INKL | 14.3.12 | 8.5 | Classic Mode | Single-language | 14/14 |
| ALL-INKL | 14.3.7 | 8.5 | Classic Mode | Multilingual | 16/16 |
| **Total** | | | | | **48/48** |

The tests covered:

- Modifying existing job functions and departments
- Modifying existing employee records
- Modifying existing translations
- Creating translations for the first time
- Creating new employee records
- Deactivating and reactivating employee records
- Automatic cache invalidation in LIST, filters and SHOW

Frontend testing was performed using Firefox in private
browsing mode and Microsoft Edge.

No regressions were detected within the tested scenarios.

**Test scope:** The results refer to the development build
of version 1.5.1. Scheduled visibility using starttime and
endtime was not retested during this test series.
The corresponding implementation remained unchanged.
A fresh installation of the final published package has
not yet been tested.

### Version 1.5.0 – release testing (1–2 December 2026)

**Environment:** TYPO3 14.3.12, PHP 8.4.24, Composer/DDEV. An existing 1.4.0 installation was updated to the 1.5.0 development build, with required database schema changes applied. The final tested code revision was `c9fb52c`.

| Test | Result |
| --- | --- |
| Composer update from 1.4.0 and database schema synchronization | Passed |
| Existing employee list, search and combined filters | Passed |
| Individual detail page assignment and removal | Passed |
| Hidden individual detail page | Passed: profile action unavailable, no automatic SHOW fallback |
| Future publication start and expired publication end | Passed |
| Automatic list visibility changes at scheduled start and end without manual cache clearing | Passed |
| Direct regular detail URL for an expired employee | Passed: 404 response |
| German/English record localization and translated filter options | Passed |
| English department, job-function, name and A–Z filter combinations | Passed |
| English SHOW view, translated description and return navigation | Passed |
| Default-language fallback in LIST and SHOW | Passed |
| Individual English detail page and language-specific choice of detail view | Passed |
| XLIFF syntax checks and corrected backend tab labels after Composer update | Passed |

Composer reported no security vulnerability advisories during the tested updates. The final XLIFF correction was installed through Composer and the affected backend labels were checked again.

**Test scope:** These are successful checks of the development build, not a fresh installation of the published 1.5.0 package. Classic Mode update to 1.5.0, exhaustive language and access combinations, additional routing and caching edge cases, and a fresh installation of the final tagged package remain unverified. Backup restoration was not tested.

### Earlier versions

| Version | Verified features and installation history |
| --- | --- |
| 1.0.x | Fresh Composer/DDEV installation on TYPO3 14.3.10; LIST/SHOW, filters, images, placeholders, Site Set and CSS settings. Classic Mode ZIP upload and manual activation of 1.0.0 on TYPO3 14.3.7. |
| 1.1.0 | Department grouping, selected combined filters, Bootstrap layout, empty results and employees without departments. Composer staging on TYPO3 14.3.6 and TER update from 1.0.1 on TYPO3 14.3.7. |
| 1.2.0 | Custom department ordering, German/English backend labels, standalone card button alignment; published to TER. Classic Mode update required a full TYPO3/PHP cache flush to resolve a dependency injection error. |
| 1.3.0 | Department descriptions and links, desktop and narrow layouts in both CSS modes, scheduled visibility, and selected frontend user-group access cases in TYPO3 14.3.6 Composer staging. |
| 1.4.0 | Continuous card grid without department headings, preserved department ordering, restoration of grouping, and standalone/Bootstrap display checks in TYPO3 14.3.6 Composer staging. |

Earlier tests were performed on the versions and environments
indicated and do not constitute exhaustive regression testing
of subsequent releases.

## Outlook and roadmap

Employee Directory will be developed incrementally, with an emphasis on ease of use, clear configuration, and a deliberately manageable feature set. **The following items are ideas or development intentions, not promised features or release dates.** They are **not part of the current feature set**.

* **Extended faceted filtering:** Further adapt available filter
  options to previously selected criteria. Since version 1.5.2,
  active alphabetical selections remain accessible even when
  combined filters return no matching employees.
* **Alternative card layouts:** Consider a more compact layout with fewer profile details alongside the existing cards.
* **Independently configurable grouping:** Allow grouping (for example, none, by department, or alphabetically by last name) and card layout to be configured separately in the future.
* **Improved back navigation:** Preserve search and filter selections when returning from a detail view to the list.
* **Additional content in the SHOW view:** Allow editors to extend
  the regular employee detail view with individually assigned
  TYPO3 content elements.
* **Pagination:** Add page navigation for larger employee directories.
* **Optional address and map display:** Consider an address field with a map on employee detail pages; technical and data-protection questions remain to be resolved.
* **CSV import:** Import employee data, for example from Excel, through a **separate, optional extension** so that the main extension remains focused.

The order, scope, and implementation of these ideas may change. No specific future version numbers have been assigned to them.

## Screenshots

### Employee directory (LIST)

[![Employee directory with search filters and employee cards](Documentation/Images/employee-list.png)](Documentation/Images/employee-list.png)

### Employee profile (SHOW)

[![Employee profile with contact details and description](Documentation/Images/employee-detail.png)](Documentation/Images/employee-detail.png)

## License

This extension is licensed under the GNU General Public License, version 2 or later (GPL-2.0-or-later).

The license is specified in [`composer.json`](composer.json). See [LICENSE](LICENSE) for the full license text.
