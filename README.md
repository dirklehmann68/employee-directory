# Employee Directory for TYPO3

[English](README.md) | [Deutsch](README.de.md)

A TYPO3 extension for managing employee profiles and displaying a searchable, filterable employee directory.

> **Project status:** Version **1.6.0** extends the regular employee detail view with TYPO3 content elements from an individually assigned page, with an optional fallback to the employee description.
>
> Dynamic page titles and employee-specific canonical and hreflang tags improve search engine optimization for employee profiles. TYPO3 CMS SEO remains optional.

## Features

* Employee profiles with salutation/title, first and last names, photo, contact details, room, location, office hours, and rich-text description.
* Separate department and job-function records.
* Three plugin variants: combined employee directory (LIST + SHOW), standalone employee list (LIST), and standalone employee detail view (SHOW).
* Optional individual TYPO3 detail pages, configurable separately for each employee translation.
* Integration of regular TYPO3 content elements into the SHOW view from an individually assigned content source page.
* Optional fallback to the employee description when no page content is available.
* Dynamic page titles for employee profiles.
* Employee-specific canonical and language-specific hreflang tags when TYPO3 CMS SEO is installed.
* Case-insensitive and accent-insensitive last-name search with support for common alternative spellings.
* Department and job-function filters containing options assigned to available employees.
* Language-specific alphabetical navigation with dynamic extensions for additional initial characters.
* Locale-aware sorting of employees, departments, and job functions.
* Standard card grid or department grouping, with optional custom department order, department descriptions and links, and a continuous grid without department headings.
* Translatable employee records, including first and last names, as well as translatable departments and job functions.
* Scheduled publication and frontend user-group access restrictions.
* Configurable filters, card content, photos, placeholders, and frontend labels.
* TYPO3 Site Set integration with standalone or Bootstrap-oriented CSS.
* Twelve supported languages: German, English, Russian, Low German, French, Dutch, Italian, Spanish, Danish, Polish, Swedish, and Czech.

### What's new in version 1.6.0

Version 1.6.0 offers greater flexibility in designing employee detail views and improves search engine optimization for multilingual employee profiles.

* Integration of regular TYPO3 content elements from an individually assigned content source page into the SHOW view.
* Optional fallback to the employee description when no page content is available.
* Updated display logic for the "View profile" button, taking the selected detail-view variant into account.
* Support for the language configuration, visibility, and access restrictions of embedded content.
* Automatic cache invalidation when embedded page content changes.
* Dynamic page titles using the employee's first and last names in the respective language version.
* Employee-specific canonical tags for the regular detail view.
* Hreflang tags for employee translations that actually exist and are accessible.
* Translations of the new backend fields and their explanatory texts in all eleven supported backend languages.

Canonical and hreflang tags require the optional TYPO3 CMS SEO system extension. All other features, including dynamic page titles, are available without this extension.

Existing employee profile layouts remain unchanged. The integration of page content is optional and disabled by default. A database schema update is required when upgrading.

### Earlier versions

Changes in earlier versions are documented in the [CHANGELOG](CHANGELOG.md). The update instructions, including the department-order upgrade wizard, remain available in this documentation.

## Preview

[![Employee directory preview with search filters and employee cards](Documentation/Images/employee-preview.png)](Documentation/Images/employee-preview.png)

## Requirements

* TYPO3 **14.3 or later, but below 15.0** (as specified by the Composer version constraints).
* PHP and database versions compatible with the TYPO3 installation.
* PHP Intl extension (`ext-intl`) for locale-aware sorting and Unicode normalization. This is already a requirement of TYPO3 Core.
* TYPO3 Core, Extbase, and Fluid (`typo3/cms-core`, `typo3/cms-extbase`, `typo3/cms-fluid`).
* A configured TYPO3 website with a site configuration, file storage, and working image processing.
* To embed page content, a working TypoScript configuration for rendering TYPO3 content elements is required; Fluid Styled Content, for example, is recommended.
* Optional: TYPO3 CMS SEO (`typo3/cms-seo`) for canonical and hreflang tags. This extension is not a mandatory dependency.

## Installation

### Composer installation

The Composer package name is `dirk-lehmann/employee-directory`; the TYPO3 extension key is `employee_directory`.

To install the latest compatible stable version, run the following commands from the TYPO3 project root:

```bash
composer require dirk-lehmann/employee-directory
vendor/bin/typo3 extension:setup --extension=employee_directory
```

When using DDEV, run:

```bash
ddev composer require dirk-lehmann/employee-directory
ddev exec vendor/bin/typo3 extension:setup --extension=employee_directory
```

The extension setup applies the required database changes. Adding the Composer package alone does not guarantee that the tables and fields have been created. Then configure the website as described in [TYPO3 setup](#typo3-setup).

### Installation without Composer (Classic Mode)

1. Install Employee Directory from the TYPO3 Extension Repository (TER) using the TYPO3 Extension Manager, or upload the extension ZIP file.
2. Check that the extension is present and active under the key `employee_directory`; activate it manually if necessary.
3. Use the TYPO3 maintenance tools to review the database schema and apply the required changes.
4. Flush the TYPO3 and PHP caches and configure the website.

For manual ZIP uploads, `composer.json`, `Classes/`, `Configuration/`, `Resources/`, `ext_emconf.php`, and the other extension files must be located directly at the archive root, not inside an additional `employee_directory/` directory. Manual installation via FTP into the Classic Mode extension directory is also possible. For ZIP upload issues, see [Troubleshooting](#troubleshooting).

### Installing a development version

For development and test environments, the extension can be installed directly from the public GitHub repository:

```bash
composer config repositories.employee-directory vcs https://github.com/dirklehmann68/employee-directory
composer require "dirk-lehmann/employee-directory:dev-main"
```

Alternatively, register a local source checkout as a Composer path repository in the **main TYPO3 project's** `composer.json` (adjust the path to your environment):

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
composer require "dirk-lehmann/employee-directory:@dev"
```

When using DDEV, prefix the Composer commands with `ddev`. Run the extension/database setup after installing development versions as well. A published stable version is recommended for production installations.

## Updating to version 1.6.0

1. Back up the extension files and the database.
2. Update the extension using the installation method appropriate to your project.
3. Synchronize the database schema.
4. Flush TYPO3 and PHP caches.
5. Verify existing employee profiles, LIST and SHOW plugins, page links, and language versions.

Version 1.6.0 adds the following fields to the `tx_employeedirectory_domain_model_employee` table:

| Field | Purpose |
| --- | --- |
| `use_page_content` | Use page content instead of the employee description. |
| `content_page` | UID of the selected content source page. |
| `content_fallback` | Use the employee description as a fallback when no page content is available. |

In Composer installations, synchronize the schema using:

```bash
vendor/bin/typo3 extension:setup --extension=employee_directory
```

When using DDEV, prefix the command with `ddev exec`. Alternatively, review and apply the required changes in the TYPO3 maintenance tools under **Admin Tools → Maintenance → Analyze Database Structure**.

The new fields are disabled or empty by default. Existing employee descriptions, individual detail pages, and plugin configurations can continue to be used unchanged. Dynamic page titles are used automatically in the regular SHOW view; canonical and hreflang tags are adjusted when TYPO3 CMS SEO is installed and appropriately configured.

### Updating from earlier versions

When updating from an earlier version, also follow the instructions for the intervening versions.

#### Updating to version 1.5.2

No database schema changes are required when updating
from version 1.5.1 to 1.5.2.

1. Back up the extension files and the database.
2. Update the extension using the installation method appropriate to your project.
3. Flush TYPO3 and PHP caches.
4. Check whether the department-order upgrade wizard is available
   and run it if required.
5. Verify existing plugin configurations, department ordering, alphabetical
   navigation, search, filters, and detail views in the configured languages.

##### Department-order upgrade wizard

Version 1.5.2 introduces an upgrade wizard that replaces
translated department UIDs stored in existing plugin configurations
with the UIDs of their original records.

The configured department order and unrelated FlexForm settings
are preserved.

Run the wizard, if required, before editing and saving existing
plugin configurations.

**TYPO3 backend (Composer and Classic Mode)**

Navigate to:

**System → Upgrade → Upgrade Wizard**

Look for:

**Employee Directory: Migrate department order**

Run the wizard if it is listed as pending.

**Command-line interface (Composer)**

From the TYPO3 project root, check the available upgrade wizards:

```bash
vendor/bin/typo3 upgrade:list
```

If the Employee Directory wizard is listed, run:

```bash
vendor/bin/typo3 upgrade:run employeeDirectory_departmentOrder
```

When using DDEV, prefix these commands with `ddev exec`.

**Migration behavior**

- Existing original record UIDs are retained.
- Translated department UIDs are replaced with original UIDs.
- The configured department order is preserved.
- Duplicate department references are removed.
- Unknown department UIDs are retained.
- Empty or invalid department-order values remain unchanged.
- Localized plugin configurations and workspace versions are included.
- Workspace records are not automatically published.

The wizard is only required when existing plugin configurations
need migration. No manual database changes are necessary.

When updating from a version earlier than 1.5.1, also review
the update instructions for the intervening versions.

#### Updating to version 1.5.0

1. Back up files and the database.
2. Update the extension using the installation method appropriate to your project.
3. In **Admin Tools → Maintenance → Analyze Database Structure**, review and apply the required schema changes, including localization fields, indexes, and the individual detail-page field.
4. Flush TYPO3 caches.
5. Verify existing employee records, filters, detail links, and any configured language versions.

#### Updating to version 1.4.0

Back up files and the database before updating, then flush TYPO3 caches. The new display option requires no database schema changes. The switch is disabled by default, so existing department-grouped layouts remain unchanged.

#### Updating to version 1.3.0

Back up files and the database before updating. After the update, synchronize the database schema using the TYPO3 maintenance tools or `vendor/bin/typo3 extension:setup` (Composer), and flush TYPO3 and PHP caches. The new fields concern department information and employee access. Verify LIST, SHOW, and the selected CSS mode afterward.

#### Updating to version 1.2.0

After updating from an earlier version to **1.2.0**,
the TYPO3 and PHP caches must be fully cleared:

**Admin Tools → Maintenance → Flush TYPO3 and PHP Cache**

This rebuilds the dependency injection container.
Otherwise, an error involving `DepartmentItemsProvider`
may occur when editing an Employee Directory plugin.

After clearing the caches, the plugin can be edited as usual.

## TYPO3 setup

1. Install and activate the extension.
2. Add the extension's Site Set (`dirk-lehmann/employee-directory`) to the set dependencies of the relevant website. The set also includes the extension's CSS.
3. Create a page or sysfolder to store employee, department, and job-function records.
4. Create departments and job functions first, then create employee records and assign their relations.
5. Add the combined **Employee directory** plugin to a frontend page, or place the standalone **Employee list** and **Employee detail** plugins on separate pages.
6. Select the record storage location in the plugin settings. Related departments and job functions must also be accessible to the repository queries.
7. For separate LIST/SHOW plugins, configure **detailPageUid** (page containing the standalone detail plugin) and **listPageUid** (page containing the standalone list plugin) in the **Site Set settings**, under page linking. Both default to `0` and must be set to the respective page IDs for navigation between separate pages. These settings are located in the Site Set settings, not in the plugin's FlexForm.
8. Flush caches if necessary and verify the frontend output.

The Site Set imports `Configuration/TypoScript/setup.typoscript`.

### Plugin variants

| Plugin | Purpose | Page linking |
| --- | --- | --- |
| **Employee directory** | Combined filterable list and detail view | The detail view is handled within the combined plugin. |
| **Employee list** | Standalone employee list | Set **Page for employee profiles** (`detailPageUid`) to the page containing **Employee detail**. |
| **Employee detail** | Standalone employee profile | Set **Page for employee list** (`listPageUid`) to the page containing **Employee list**. |

For navigation between separate LIST/SHOW pages, **both** page IDs must be set under **Sites → Settings → Employee Directory → Page linking**.

### Display and filter settings

* **Sites → Settings → Employee Directory → Filter:** Toggle name search, job-function filter, department filter, and alphabetical filter independently. If all three form filters are disabled, the Apply and Reset buttons disappear as well; the alphabetical filter is independent. The alphabetical navigation adapts to the current frontend language and is dynamically extended when required.
* **Sites → Settings → Employee Directory → Appearance:** Switch between **Standalone CSS** and **Bootstrap CSS**. The corresponding stylesheet is included according to the selected mode. Bootstrap must be included separately when using the Bootstrap mode.
* **Sites → Settings → Employee Directory:** Optionally override frontend labels. Empty overrides fall back to the translated defaults.
* **Content element → Plugin → Display:** Under **Employee list display**, choose **Standard view** or **Grouped by department**. The standard view remains unchanged. In grouped mode, department headings appear above the relevant cards. The alphabetical filter applies to employee **last names**, not department names.
* **Content element → Plugin → Display:** When **Grouped by department** is selected, **Department order** lets editors choose and arrange departments from the configured record storage. Selected departments are displayed first in the chosen order; unselected departments follow in locale-aware alphabetical order. Groups without visible employees are not shown, and employees without an assigned department appear in the final group. Leaving the custom order empty preserves locale-aware alphabetical department sorting. Department labels are displayed in the plugin's language while original record UIDs are stored internally. This ensures consistent department ordering across language versions. This setting affects LIST only, not SHOW.
* **Content element → Plugin → Display:** With **Grouped by department** selected, the **Hide department headings** switch becomes available. When enabled, department headings, descriptions, and links are omitted. All employee cards appear in one continuous grid, while the order configured under **Department order** is preserved. The switch is disabled by default and affects LIST only, not SHOW.
* **Content element → Plugin → Card content:** Toggle job function, department, phone, email, location, room, and office hours independently.
* **Content element → Plugin → Images:** Toggle employee photos and placeholders for missing photos. Disabling photo display also disables the placeholder.

The card-content and image toggles affect the **LIST view only**, not the fields in the **SHOW detail view**. The record storage starting point must be configured in the list plugin as described above.

### Department information

A department record can contain an optional description displayed as a subline or paragraph. An optional link leads to further information. Both the description and link appear above the associated cards in the department-grouped LIST view; the ungrouped list is unaffected. The link uses an arrow icon with a visible keyboard focus indicator.

## Human-readable URLs (Route Enhancer)

Without suitable routing configuration, TYPO3 may generate detail-view URLs containing Extbase query parameters. For readable employee URLs, configure a Route Enhancer in the **site configuration of the relevant website** (`config/sites/<site-identifier>/config.yaml`, depending on the project structure). **The extension supports detail-view requests with and without a Route Enhancer and does not install this configuration automatically.**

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

* `limitToPages` restricts each enhancer to its corresponding plugin page. Without this restriction, the two enhancers may interfere with each other and affect the mapping of the `employee` argument.
* `routeFieldName: slug` refers to the employee record's slug field, which must be populated correctly for each record.
* For separate LIST/SHOW plugins, `detailPageUid` and `listPageUid` must also point to the corresponding pages in the **Site Set settings**.
* **Multiple TYPO3 sites:** In an earlier test, employees stored under a different site could be listed via the configured Extbase starting point, while slug resolution through `PersistedAliasMapper` returned a 404. An employee stored within the demo site's page tree could be opened by slug. This is an observation from our installation, not a general conclusion for all TYPO3 configurations. If you encounter a 404, also check which site the records belong to and their storage location.
* Each TYPO3 site requires its own suitable site configuration and correct `limitToPages` values. Flush TYPO3 caches after changes if necessary.

## Usage

Visitors can search for employees by last name and filter by job function, department, or the first letter of the last name. When available, the **"View profile"** button opens the detail view or an individually linked TYPO3 page. In the regular SHOW view, **"Overview"** returns to the unfiltered employee list.

### Employee visibility and access

In the employee record's **Access** tab, editors can configure publication start, publication end, and frontend user groups in addition to the **"Hide record"** setting.

These restrictions apply to LIST and SHOW. Inaccessible employees are excluded from the list; a direct request for an unavailable employee profile returns a 404 response. At least one frontend user group must exist before a group can be selected.

### Designing employee detail views

Three options are available for each employee profile:

| Variant | Display |
| --- | --- |
| Regular detail view with description | The usual employee information and rich-text description are displayed in SHOW. |
| Regular detail view with page content | The usual employee information is retained; TYPO3 content elements from a selected page are embedded instead of the description. |
| Individual TYPO3 detail page | A linked TYPO3 page replaces the regular SHOW view entirely. |

The settings are located in the employee record's **Detail view** tab and can be configured differently for individual employee translations.

#### Description in the employee record

Without additional configuration, the rich-text description is displayed as usual in the regular detail view. It can be used, for example, for an introduction, biographical information, or a personal motto.

#### TYPO3 content elements in the regular SHOW view

Starting with version 1.6.0, editors can replace the description with regular TYPO3 content elements from a selected page. This allows more flexible profile layouts without having to create a completely standalone employee detail page.

The following settings are available in the **Detail view** tab:

| Setting | Purpose |
| --- | --- |
| **Use page content** | Enables the integration of TYPO3 content elements instead of the description. |
| **Content source page** | Specifies the source page whose content elements are used in SHOW. |
| **Use description as fallback** | Displays the description when no page content is available. |

**Setup:**

1. Create or select a suitable content source page within the same TYPO3 site.
2. Create the content elements to be displayed in the **Normal** column (`colPos = 0`).
3. Open the employee record, switch to the **Detail view** tab, and enable **Use page content**.
4. Select the page containing the content elements.
5. Enable **Use description as fallback** if needed.
6. Save and verify the output in the regular SHOW view.

Only content elements from the **Normal** column are used. They are rendered using the project's TYPO3 content-rendering configuration. The extension respects the language configuration, visibility, and access restrictions of the source page (including its parent pages) and its content. Employee profiles are updated through TYPO3's caching mechanisms when embedded content changes. Employee Directory's own plugins are not embedded again as page content.

#### Description fallback behavior

| Use page content | Page content available | Description fallback | Output |
| --- | --- | --- | --- |
| No | – | – | Employee description, if present |
| Yes | Yes | Either | Page content |
| Yes | No | Yes | Employee description, if present |
| Yes | No | No | Neither description nor page content |

Page content and the employee description are not displayed simultaneously. The availability of page content is determined when the profile is rendered.

#### Individual detail pages

In the **Detail view** tab, an individual TYPO3 page can optionally be linked. It takes precedence over both regular SHOW variants and replaces the employee profile regardless of whether a description or embedded page content has been configured.

If an individually assigned detail page is unavailable, the extension deliberately does not fall back automatically to the regular employee detail view. The explicit page assignment takes precedence.

Content, page titles, SEO information, and navigation back to the employee directory are configured on the individual page itself.

#### When does "View profile" appear?

| Employee record configuration | Button |
| --- | --- |
| Individual detail page with a valid page link | Yes, link to the individual page |
| Regular detail view with description | Yes |
| Regular detail view without description | No |
| Page content enabled and source page assigned | Yes, link to the regular SHOW view |
| Page content enabled, no source page assigned, fallback enabled and description present | Yes |
| Page content enabled, no source page assigned, and no usable description fallback | No |

For the standalone LIST plugin, a valid detail page ID (`detailPageUid`) must also be configured when linking to the regular SHOW view.

If a content source page is assigned, the button can appear even when no content elements are available on that page at the time of the detail request. The availability of page content is only checked in SHOW.

## Search engine optimization (SEO)

### Dynamic page titles

The regular SHOW view automatically provides TYPO3 with the employee's first and last names as the page title. For translated employee records, the localized name is used. TYPO3 continues to determine how the full page title is composed, for example in combination with the website title.

This feature does not require TYPO3 CMS SEO. The LIST view and individually linked TYPO3 detail pages retain their own page titles.

### Canonical tags

When TYPO3 CMS SEO is installed and appropriately configured, the canonical tag of the regular SHOW view points to the URL of the employee profile currently being displayed in the respective language, rather than merely to the underlying detail page.

The website's routing configuration is taken into account. This works with both human-readable URLs and the required Extbase query parameters; the extension does not deliberately carry over plugin parameters unrelated to the profile. Global URL settings in the project must still be taken into account.

Canonical URLs explicitly configured by editors, TYPO3 settings that disable canonical tags or prevent indexing, and TYPO3's native handling of pages that reuse content (`content_from_pid`) take precedence.

### Hreflang tags

Hreflang tags connect the language versions of an employee profile that are actually available. Employee Directory takes into account the language alternatives provided by TYPO3 and the availability of the employee record in the target language.

* Only accessible employee profiles in the default language or with an actual translation are considered as language alternatives.
* An employee record that falls back to the default language is not considered a separate translation.
* If only one language version is available, or if the current view merely displays a language fallback, no employee-specific hreflang tags are generated.
* The `x-default` reference provided by TYPO3 is adjusted to the default-language employee profile, provided that this version of the profile is available.
* Language variants with an individually assigned detail page are not included as alternative regular SHOW views. Their SEO links are maintained on the individual TYPO3 pages.

### Optional TYPO3 CMS SEO

| Feature | Without TYPO3 CMS SEO | With TYPO3 CMS SEO |
| --- | --- | --- |
| Dynamic page title | Yes | Yes |
| Employee-specific canonical tags | – | Yes |
| Employee-specific hreflang tags | – | Yes, when translations are available |

Individual SEO titles, meta descriptions, and Open Graph information per employee are not yet part of the extension's feature set.

## Languages and multilingual records

Employee Directory supports twelve languages.

| Language | Locale | Frontend | Backend |
| --- | --- | --- | --- |
| English | `en` | Yes | Yes |
| German | `de` | Yes | Yes |
| Low German | `nds_DE` | Yes | – |
| Russian | `ru` | Yes | Yes |
| French | `fr` | Yes | Yes |
| Dutch | `nl` | Yes | Yes |
| Italian | `it` | Yes | Yes |
| Spanish | `es` | Yes | Yes |
| Danish | `da` | Yes | Yes |
| Polish | `pl` | Yes | Yes |
| Swedish | `sv` | Yes | Yes |
| Czech | `cs` | Yes | Yes |

Low German is available for frontend labels.
The other eleven languages include frontend and backend interface translations. The three new backend fields for page content and their explanatory texts are available in all eleven backend languages.

Interface labels and database record translations are maintained
separately. Translating the interface does not automatically
translate employee records, departments, or job functions.

The locale identifiers in the table refer to the supplied translations.
Configure the appropriate site locales and language fallback
behavior in TYPO3.

### Setting up a multilingual directory

1. Configure the required languages and the desired fallback behavior in the TYPO3 site configuration.
2. Translate the directory page and, when using separate plugins, the page containing the regular SHOW view. Ensure that the translated pages and their plugin content elements are enabled.
3. Translate the record storage folder as needed for the TYPO3 backend workflow.
4. Translate employee, department, and job-function records using TYPO3's translation tools and enable the translations.
5. Keep employee relations assigned to the original department and job-function records. TYPO3 resolves their translations in the frontend.
6. When using individual detail pages or embedded page content, create and enable the required page and content element translations and verify the language-specific assignments in the employee records.
7. Verify the list, filter options, detail views, dynamic page titles, and navigation in each language. If TYPO3 CMS SEO is installed, also check canonical and hreflang tags.

With the site configured to fall back to the default language, untranslated records can remain visible in their original language while interface labels follow the current frontend language.

### Localized employee names

Employee first and last names can be localized independently
using TYPO3's translation workflow.

Editors can retain synchronization with the original record
or enter a language-specific spelling of an employee's name.

The localized last name is used for:

- Display in LIST and SHOW views.
- Generation of the dynamic page title in the SHOW view, together with the localized first name.
- Alphabetical filtering.
- Last-name searching.
- Locale-aware employee sorting.

This allows employee names to be displayed and searched using
the appropriate spelling or writing system for each language.

### Language-specific alphabets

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

### Locale-aware sorting

Employee sorting uses the PHP Intl Collator and follows the
locale of the current frontend language.

Employees are sorted by last name, followed by first name.

Job functions, departments, and department groups are also
sorted according to the current locale. Natural numeric sorting
is supported for job-function and department titles.

Individually configured department priorities take precedence
over alphabetical department sorting.

### Tolerant last-name search

Last-name searching is case-insensitive and accent-insensitive.
Common alternative spellings are also supported.

| Last name | Example search terms |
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
diacritical marks and common alternative spellings.

### Language-specific detail views

The choice of detail-view variant can be configured independently for each translation of an employee record. For example, the following combinations are possible:

| Language | Configuration | Result |
| --- | --- | --- |
| German | Individual detail page assigned | Standalone TYPO3 page |
| English | No individual page assigned, page content disabled, description present | Regular SHOW view with description |
| French | No individual page assigned, page content enabled, source page assigned | Regular SHOW view with embedded content elements |

When using individual detail pages or embedded page content, create and enable the required page and content element translations. Language-specific assignments can be configured in the respective employee record.

The language fallback behavior configured in TYPO3 determines which records and page content are available in a language. Independently of this, the optional description fallback determines whether the employee description is displayed when no page content is available.

## Integration with TYPO3 News

The integration of regular TYPO3 content elements also allows other TYPO3 plugins to be used in an employee detail view, such as a News plugin. A project-specific integration can make it possible to display related news items and preserve the employee context when navigating between the news list, news detail view, and employee profile.

A complete configuration example with TypoScript and Fluid adjustments is available in the separate [News integration guide](Documentation/NewsIntegration.md).

TYPO3 News is not a mandatory dependency of Employee Directory. The adjustments are configured in each project only when needed. Embedded third-party plugins may generate their own metadata or navigation logic; their interaction with employee profiles must be checked for each project.

## Known limitations and intentional behavior

* Pagination for large employee directories is not yet available.
* Multiple independently filterable plugin instances on the same page have not yet been tested.
* Route Enhancers for human-readable URLs must be configured for each project.
* Returning to the list does not yet preserve active search and filter criteria.
* Embedded page content is taken exclusively from the Normal column (`colPos = 0`).
* When the integration of page content is enabled and a content source page is assigned, "View profile" may appear even if no content elements are currently available. Availability is checked in SHOW.
* If an individually assigned detail page is unavailable, the extension deliberately does not fall back automatically to the regular employee detail view. The explicit page assignment takes precedence.
* The integration of other extensions, custom TypoScript and template adjustments, and their effects on navigation and metadata must be checked for each project.

## Troubleshooting

| Problem | What to check |
| --- | --- |
| No employees are shown | Check the record storage starting point, storage location, language configuration, record visibility, publication times, and access restrictions. |
| Department or job function is missing from a filter | Check that it exists, is accessible, and is assigned to available employees. |
| No CSS styling | Check Site Set dependencies and the selected CSS mode. Bootstrap must be included separately. Additional TypoScript records must not inadvertently clear the Site Set configuration. |
| Images are missing | Check file references, access permissions, and TYPO3 image processing. |
| Interface labels are translated but employee data appears in the default language | Check that page, plugin, and record translations are enabled and verify the site's language fallback settings. |
| Custom department order is incorrect after updating to 1.5.2 | Run the upgrade wizard **Employee Directory: Migrate department order** if required and verify the configured department order. |
| Department-order upgrade wizard is not listed | The wizard is only pending when existing plugin configurations require migration. Check that the extension is active and that TYPO3 and PHP caches have been cleared. |
| Additional letters, numbers, or special characters appear after the standard alphabet | This is intentional: initial characters not covered by the current language's standard alphabet are added dynamically and visually separated. |
| An active alphabetical filter remains visible although no employees match | This is intentional so that the filter remains accessible. Adjust or reset the filters. |
| Detail request or slug URL returns 404 | Check visibility, access restrictions, language, employee record, slug, site assignment, and routing, including `limitToPages`. |
| The standalone SHOW view's back link is missing or triggers a `RequiredArgumentMissingException` in older versions | Set `listPageUid` in **Sites → Settings → Employee Directory → Page linking** to the actual page containing the standalone list; also check `detailPageUid`. |
| Embedded page content is missing | Check **Use page content**, the assigned source page, the Normal column (`colPos = 0`), language configuration, access restrictions, visibility, and TypoScript rendering configuration. |
| Description fallback is not displayed | Check **Use description as fallback** and ensure that a description has been entered. When page content is available, the description is intentionally omitted. |
| Employee description is missing or rich text renders unexpectedly | Check the description, selected detail-view variant, rich-text editor, and effective TypoScript configuration. |
| "View profile" button is missing | Check for a valid individual page link, a description, or enabled page content. For separate LIST/SHOW plugins, also check the `detailPageUid` page-linking setting. |
| Dynamic page title is missing | Check that the regular SHOW view is used, that the Site Set is included, the TypoScript configuration of the page title providers, and any project-specific overrides. |
| Canonical or hreflang tags are missing | Check that TYPO3 CMS SEO is installed and configured, and verify TYPO3's native canonical settings and available page and employee translations. Language fallbacks are not separate employee translations. |
| Changes are not visible in the frontend | Check record and language assignments, publication times, access restrictions, and frontend, TYPO3, and PHP caches. For external cache layers, also consider their invalidation mechanisms. |
| Links from embedded third-party plugins lose the employee context | Check project-specific routing and template configuration. For TYPO3 News, see the [News integration guide](Documentation/NewsIntegration.md). |
| Returning to the list loses active filters | Known limitation: the regular back link leads to the unfiltered overview. |
| Frontend user groups are missing from the Access tab | Create at least one frontend user group. |
| After updating to 1.2.0: `DepartmentItemsProvider::__construct()` / `Too few arguments` when editing the plugin | Run **Admin Tools → Maintenance → Flush TYPO3 and PHP Cache** to fully clear TYPO3 and PHP caches and rebuild the dependency injection container. |
| After updating to 1.6.0: `EmployeePageTitleProvider` is reported as a non-existent service | Synchronize the database schema and run **Admin Tools → Maintenance → Flush TYPO3 and PHP Cache** to fully clear TYPO3 and PHP caches and rebuild the dependency injection container. |
| ZIP upload reports `Extension employee_directory is not available` | In a Classic Mode installation, disabling `automaticInstallation` ("Install extensions automatically after download from TER or file upload") under **System → Settings → Extension Configuration → extensionmanager**, uploading the ZIP again, and manually activating the extension resolved the issue. This is a troubleshooting tip for the described error, not a general installation requirement. |

## Test status

The extension is tested in Composer and Classic Mode installations.

| Environment | Installation type | Status |
| --- | --- | --- |
| Local DDEV | Composer | Development and regression tests for 1.6.0 under TYPO3 14.3.12, plus a fresh installation of the local 1.6.0 package under TYPO3 14.3.14 |
| Mittwald | Composer | Tests of earlier versions |
| ALL-INKL | Classic Mode | Update from version 1.5.2 to 1.6.0 in a production, multilingual TYPO3 14.3.14 installation with T3SBootstrap |

Testing for version 1.6.0 covered, in particular:

* Combined LIST/SHOW plugin and separate LIST/SHOW plugins, navigation, and existing filter functionality.
* Regular employee descriptions, embedded TYPO3 content elements, description fallback, and individual detail pages, including their order of precedence.
* Multilingual employee profiles and page content, language fallbacks, visibility, scheduled publication, and access restrictions.
* Automatic cache invalidation when employee records, translations, or embedded page content change, as well as time-dependent cache lifetimes.
* Dynamic page titles and employee-specific canonical and hreflang tags.
* Respect for canonical URLs explicitly set by editors and TYPO3 settings that prevent indexing.
* Detail requests with Extbase query parameters and Route Enhancers using `StaticRangeMapper` and `PersistedAliasMapper`.
* Project-specific integration with TYPO3 News.
* Fresh Composer installation and operation without TYPO3 CMS SEO and TYPO3 News.
* Update of an existing Classic Mode installation, including the database schema and reference index.
* PHP syntax, XLIFF files, German and English backend labels, and verification that the installed files match the development version.

These statements refer to the development and installation versions actually tested. Project-specific configurations and integration with other extensions must be checked individually.

## Outlook and roadmap

Employee Directory is being developed incrementally, with an emphasis on ease of use, straightforward configuration, and a deliberately limited feature set. The following items are ideas or development intentions, not commitments to specific features or release dates. They are not part of the current feature set.

* **Plugin-specific configuration:** Additional settings currently configured through the Site Set, such as page linking, should become individually configurable in the plugin where needed.
* **Custom additional fields:** Extend employee records with additional fields and labels that administrators can define. This would allow project-specific information to be stored and displayed without adding numerous predefined fields to the extension's standard feature set.
* **Individual SEO information:** Optional SEO title and meta description for individual employee profiles.
* **Open Graph:** Individual title, description, and image settings for shared employee profiles.
* **Pagination:** Page navigation for larger employee directories.
* **Improved back navigation:** Preserve search and filter settings when navigating from the detail view back to the list.
* **Enhanced faceted filtering:** Adapt the available filter options more closely to the search criteria already selected.
* **Alternative card layouts:** In addition to the current card layout, a more compact layout with reduced profile information is conceivable.
* **Independently configurable grouping:** In the future, grouping (for example none, by department, or alphabetically by last name) and card layout should be configurable separately.
* **Optional address and map display:** An address field with possible map integration in the employee detail view; technical and data protection questions still need to be clarified.
* **CSV import:** Import employee data, for example from Excel, through a separate, optionally installable extension to keep the main extension focused.

The order, scope, and technical implementation may change during development. These ideas are not currently assigned to specific version numbers.

## Screenshots

### Employee directory (LIST)

![Employee directory with search and filter functionality](Documentation/Images/employee-list.webp)

### Classic employee detail view (SHOW)

![Employee detail view with employee description](Documentation/Images/employee-detail.webp)

### Employee detail view with embedded page content

![Employee detail view with TYPO3 content elements, carousel, and multi-column layout](Documentation/Images/employee-detail-content.webp)

### Backend configuration of the detail view

![Configuration of page content and the description fallback in the employee record](Documentation/Images/employee-backend-detail.webp)

## License

This extension is licensed under the GNU General Public License, version 2 or any later version (GPL-2.0-or-later).

The license is specified in [`composer.json`](composer.json). The full license text is available in the [LICENSE](LICENSE) file.
