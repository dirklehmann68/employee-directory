# Changelog

All notable changes to Employee Directory for TYPO3 are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.6.0] - 2026-12-22

### Added

- Added optional rendering of regular TYPO3 content elements from an
  individually assigned content source page in the regular SHOW view,
  while retaining the employee information and overview link.
- Added an optional fallback to the employee description when no page
  content is available.
- Added three employee record fields: `use_page_content`, `content_page`,
  and `content_fallback`, with backend labels and explanatory texts in
  all eleven supported backend languages.
- Added support for language-aware rendering of embedded page content,
  respecting the visibility and access restrictions of the source page,
  its parent pages, and its content elements.
- Added automatic cache invalidation for changes to embedded page
  content and cache lifetime handling for time-dependent availability.
- Added dynamic page titles using the employee's localized first and
  last names in the regular SHOW view, without requiring TYPO3 CMS SEO.
- Added employee-specific canonical and hreflang tags for the regular
  SHOW view when the optional TYPO3 CMS SEO extension is installed
  and appropriately configured. Hreflang alternatives are limited to
  actual, accessible language versions of the employee profile.

### Changed

- Updated the `View profile` button logic to account for the configured
  detail-view variant, assigned page content, and description fallback.
- Individual TYPO3 detail pages retain precedence over both regular
  SHOW variants. Existing profile configurations remain usable without
  enabling the new page content option.
- Employee-specific SEO handling respects editorial canonical URLs,
  TYPO3's canonical and indexing settings, and native handling of
  pages that reuse content (`content_from_pid`). Language fallbacks
  are not treated as separate employee translations.
- Updated the English and German README files, including installation,
  upgrade, detail-view, SEO, multilingual, and troubleshooting guidance.
- Added separate English and German documentation for an optional,
  project-specific integration with TYPO3 News.
- Updated the documentation screenshots to illustrate both regular
  SHOW variants and the new backend configuration.

### Testing

- Tested development and regression scenarios in Composer installations
  with TYPO3 14.3.12 and a fresh installation of the local 1.6.0 package
  with TYPO3 14.3.14.
- Verified the update from 1.5.2 to 1.6.0 in a production Classic Mode
  installation with TYPO3 14.3.14, T3SBootstrap, and twelve site languages.
- Verified existing LIST and SHOW behavior, search and filters,
  all three detail-view variants, description fallback, multilingual
  rendering, and automatic cache invalidation.
- Verified dynamic page titles, canonical and hreflang tags, language
  fallbacks, editorial canonical overrides, and noindex behavior.
- Tested detail requests with Extbase query parameters and Route
  Enhancers using `StaticRangeMapper` and `PersistedAliasMapper`.
- Verified operation without TYPO3 CMS SEO and TYPO3 News, and tested
  a project-specific integration with TYPO3 News.
- Checked the database schema and reference index after updating the
  Classic Mode installation.
- No regressions detected within the tested scenarios.

### Upgrade notes

- Back up the TYPO3 installation files and database before updating.
- Synchronize the database schema to add `use_page_content`,
  `content_page`, and `content_fallback` to the employee table
  (`tx_employeedirectory_domain_model_employee`).
- Composer installations can apply the required schema changes using:

  `vendor/bin/typo3 extension:setup --extension=employee_directory`

- In Classic Mode installations, use **Admin Tools → Maintenance →
  Analyze Database Structure** to review and apply the required changes.
- Fully clear the TYPO3 and PHP caches after updating, using
  **Admin Tools → Maintenance → Flush TYPO3 and PHP Cache**.
  If a non-existent `EmployeePageTitleProvider` service is reported,
  ensure that the required schema changes have been applied and that
  the dependency injection container has been rebuilt.
- The new page content settings are disabled or empty by default.
  Existing descriptions, individual detail pages, and plugin
  configurations do not require migration for this feature.
- Verify existing LIST and SHOW views, page linking, language versions,
  and SEO output after updating.
- When upgrading from versions earlier than 1.5.2, also review the
  update notes for the intervening versions, including the
  department-order upgrade wizard where applicable.

## [1.5.2] - 2026-12-10

### Added

- Added French, Dutch, Italian, Spanish, Danish, Polish, Swedish,
  and Czech translations for frontend and backend interfaces.
- Added language-specific alphabets for alphabetical employee filtering,
  including Swedish, Danish, Polish, Czech, Spanish, and Russian.
- Added support for the complete Czech alphabet with 42 letters,
  including the digraph CH as an independent alphabetical filter.
- Added dynamic alphabet extensions for initial characters not covered
  by the standard alphabet of the current language, including foreign
  letters, numbers, and special characters.
- Added a visual separator between the standard alphabet and
  dynamically added initial characters in standalone and Bootstrap mode.
- Added an upgrade wizard to migrate translated department UIDs
  in existing plugin configurations to their original record UIDs.

### Changed

- Employee first and last names can now be localized independently
  while retaining TYPO3's language synchronization option.
- Introduced locale-aware employee sorting using the PHP Intl Collator,
  taking both last names and first names into account.
- Introduced locale-aware sorting of job functions, departments,
  and department groups, including natural numeric sorting
  of job-function and department titles.
- Improved last-name searching with case-insensitive and
  accent-insensitive matching, including common alternative spellings
  such as umlauts and their expanded forms.
- Improved the department-order configuration in the backend
  by displaying department labels in the plugin's language
  while storing original department record UIDs.
- Preserved individually configured department priorities across
  language versions, followed by remaining departments in
  locale-aware alphabetical order.

### Fixed

- Fixed incorrect alphabetical filtering and employee sorting
  for language-specific letters and accented characters.
- Fixed inconsistent last-name search results caused by
  database-dependent character comparison.
- Fixed missing alphabetical navigation entries for employee names
  beginning with characters outside the standard alphabet.
- Fixed disappearing active alphabetical filters when combined
  search and filter criteria return no matching employees.
- Fixed duplicate department entries in multilingual
  plugin configuration.
- Fixed individually configured department ordering when
  localized department records are used.

### Testing

- Tested Composer and Classic Mode installations.
- Tested single-language and multilingual configurations.
- Verified alphabetical filtering, locale-aware sorting,
  tolerant name searching, and combined filter behavior.
- Verified responsive alphabetical navigation in standalone
  and Bootstrap mode, including light and dark mode.
- Successfully completed all ten Czech alphabet test groups,
  including responsive layouts down to 320 px.
- Verified the upgrade wizard using both the TYPO3 command-line
  interface and the backend Upgrade Wizard module.
- Verified migration of localized plugin configurations
  and workspace versions, including subsequent publication.
- Verified preservation of unrelated plugin configurations
  during department-order migration.
- No regressions detected within the tested scenarios.

### Upgrade notes

- Back up the TYPO3 installation files and database before updating.
- Clear the TYPO3 and PHP caches after updating.
- Check the TYPO3 Upgrade Wizard module for the following wizard:
  **Employee Directory: Migrate department order**.
- Execute the upgrade wizard if it is listed as requiring an update.
  It converts translated department UIDs to their original record UIDs
  while preserving the configured department order.
- Composer installations can also execute the wizard using:

  `vendor/bin/typo3 upgrade:run employeeDirectory_departmentOrder`

- The upgrade wizard is only required when existing plugin
  configurations contain department-order values requiring migration.
- No database schema changes are required when updating from
  version 1.5.1.
- Verify multilingual employee lists, alphabetical filters,
  and individually configured department ordering after updating.

## [1.5.1] - 2026-12-04

### Fixed

- Fixed cache invalidation when existing translations of job functions
  and departments are modified.
- Fixed cache invalidation when translations of job functions
  and departments are created for the first time.
- Added table-level cache tags for employees, job functions
  and departments in both LIST and SHOW views.

### Testing

- Successfully verified 48 test checkpoints across three installations.
- Tested Composer and Classic Mode installations.
- Tested single-language and multilingual configurations.
- No regressions detected within the tested scenarios.
- No database schema changes required.

## [1.5.0] - 2026-12-02

### Added

- Support for localized employee, department, and job-function records using TYPO3's translation workflow, including language fallback according to the site configuration.
- Optional links from employee records to individual TYPO3 pages as an alternative to the regular SHOW detail view.
- Language-specific detail page selection: each employee translation can use an individual TYPO3 page or the regular SHOW view independently.
- Russian interface translations.

### Changed

- The profile button is disabled when the assigned individual detail page is hidden; it does not automatically fall back to the regular SHOW view. Removing the page assignment restores the regular SHOW behavior when an employee description is available.
- Restructured and updated the English and German README files with multilingual setup instructions, individual detail page configuration, and release test results.

### Fixed

- Fixed employee cards in standalone mode so that the content column uses the full card width when neither an employee image nor a placeholder image is displayed.
- Improved cache invalidation when employee records change.
- Improved cache handling for scheduled employee visibility, allowing employees to appear or disappear at their configured publication times without manually clearing caches in the tested setup.
- Added the missing XLIFF 1.2 namespace to all ten language files, resolving missing backend tab labels.
- Corrected XML formatting in the Russian language files without changing translation text.

### Upgrade notes

- Back up the TYPO3 installation files and database before updating.
- Review and apply the required database schema changes using the TYPO3 maintenance tools, including localization fields, the individual detail page field, and related indexes.
- Clear the TYPO3 caches after updating.
- For multilingual installations, ensure that the relevant page and plugin translations are configured and enabled, and verify the site language fallback settings.
- Verify LIST and SHOW behavior, including individual detail page assignments, before deploying to production.

## [1.4.0] - 2026-11-21

### Added

- Added an optional setting to hide department headings in the department-grouped LIST view.
- Employees are displayed in one continuous card grid while preserving the configured department order.

### Changed

- Updated German and English plugin configuration labels and descriptions for the new setting.

### Upgrade notes

- Clear the TYPO3 caches after updating.
- No database schema changes are required.

## [1.3.0] - 2026-11-18

### Added

- Optional department descriptions in the department-grouped LIST view, displayed either as a subline or as a paragraph.
- Optional links to further department information, with a keyboard-accessible link and a translated accessible label.
- Support for TYPO3's employee record publication start and end fields (`starttime` and `endtime`).
- Support for employee record access restrictions based on frontend user groups (`fe_group`).

### Changed

- Updated standalone and Bootstrap stylesheets to accommodate department information and links, including hover and keyboard focus states.
- Updated German and English documentation and interface labels for the new features.

### Upgrade notes

- Synchronize the database schema after updating to add the new department and employee fields.
- Clear the TYPO3 and PHP caches after updating.
- Frontend user group selection is available in employee records when frontend user groups exist in TYPO3.

## [1.2.1] - 2026-11-13

### Fixed

- Corrected the employee card image layout below 576 px in standalone mode by making the card columns full width on small screens.
- Bootstrap styling remains unchanged.

## [1.2.0] - 2026-11-11

### Added

- Configurable department ordering in the department-grouped LIST view. Selected departments appear first in the configured order, followed by remaining departments alphabetically. Employees without a department remain last.

### Changed

- Improved German and English descriptions of plugin configuration options.

### Fixed

- Improved alignment of the detail buttons at the bottom of employee cards in standalone mode.

### Upgrade notes

- Clear the TYPO3 and PHP caches to rebuild the dependency injection container when updating from an earlier version. An outdated container may cause an error involving `DepartmentItemsProvider`.

## [1.1.0]

### Added

- Optional department grouping for the employee list, with alphabetical department ordering and a separate final group for employees without a department.
- Dedicated Display tab in the plugin settings for switching between standard and department-grouped views.

## [1.0.1]

### Fixed

- Removed the Bootstrap `bg-light` class from employee cards to avoid overriding their intended background styling.
- Added vertical spacing to the Bootstrap filter row using `gy-3`.

## [1.0.0]

### Added

- Initial release of Employee Directory for TYPO3 14.3.

<!-- Historical entries are reconstructed from project documentation and development records. -->

[1.6.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.6.0
[1.5.2]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.5.2
[1.5.1]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.5.1
[1.5.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.5.0
[1.4.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.4.0
[1.3.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.3.0
[1.2.1]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.2.1
[1.2.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.2.0
[1.1.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.1.0
[1.0.1]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.0.1
[1.0.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.0.0
