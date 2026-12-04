# Changelog

All notable changes to Employee Directory for TYPO3 are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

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

[1.5.1]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.5.1
[1.5.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.5.0
[1.4.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.4.0
[1.3.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.3.0
[1.2.1]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.2.1
[1.2.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.2.0
[1.1.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.1.0
[1.0.1]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.0.1
[1.0.0]: https://github.com/dirklehmann68/employee-directory/releases/tag/v1.0.0
