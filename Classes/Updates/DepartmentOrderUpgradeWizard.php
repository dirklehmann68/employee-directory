<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\Updates;

use TYPO3\CMS\Core\Attribute\UpgradeWizard;
use TYPO3\CMS\Core\Upgrades\UpgradeWizardInterface;
use TYPO3\CMS\Core\Upgrades\DatabaseUpdatedPrerequisite;
use TYPO3\CMS\Core\Database\ConnectionPool;

/**
 * Migrates department-order configurations introduced in version 1.2.0
 * to the language-independent UID handling of version 1.5.2.
 *
 * Translated department UIDs are replaced with original record UIDs.
 * The configured order and unrelated FlexForm settings are preserved.
 *
 * Localized plugin records and workspace versions are included.
 * Workspace records are not automatically published.
 */

#[UpgradeWizard('employeeDirectory_departmentOrder')]
final class DepartmentOrderUpgradeWizard implements UpgradeWizardInterface
{
    private const PLUGIN_TYPES = [
        'employeedirectory_employeelist',
        'employeedirectory_employeelistonly',
    ];

    private const DEPARTMENT_TABLE =
        'tx_employeedirectory_domain_model_department';

    public function __construct(
        private readonly ConnectionPool $connectionPool
    ) {
    }

    public function getTitle(): string
    {
        return 'Employee Directory: Migrate department order';
    }

    public function getDescription(): string
    {
        return 'Converts translated department UIDs in existing plugin '
            . 'configurations to their original UIDs while preserving '
            . 'the configured department order.';
    }

    public function updateNecessary(): bool
    {
        $uidMap = $this->getDepartmentUidMap();

        if ($uidMap === []) {
            return false;
        }

        foreach ($this->getPluginRecords() as $record) {
            $flexForm = (string)$record['pi_flexform'];

            if ($this->migrateFlexForm($flexForm, $uidMap) !== $flexForm) {
                return true;
            }
        }

        return false;
    }

    public function executeUpdate(): bool
    {
        $uidMap = $this->getDepartmentUidMap();

        if ($uidMap === []) {
            return true;
        }

        $connection = $this->connectionPool
            ->getConnectionForTable('tt_content');

        foreach ($this->getPluginRecords() as $record) {
            $flexForm = (string)$record['pi_flexform'];

            $migratedFlexForm = $this->migrateFlexForm(
                $flexForm,
                $uidMap
            );

            if ($migratedFlexForm === $flexForm) {
                continue;
            }

            // Prevent overwriting a FlexForm that has changed
            // since it was read, or a record that has been deleted.
            $affectedRows = $connection->update(
                'tt_content',
                [
                    'pi_flexform' => $migratedFlexForm,
                ],
                [
                    'uid' => (int)$record['uid'],
                    'pi_flexform' => $flexForm,
                    'deleted' => 0,
                ]
            );

            if ($affectedRows !== 1) {
                return false;
            }
        }

        return true;
    }

    public function getPrerequisites(): array
    {
        return [
            DatabaseUpdatedPrerequisite::class,
        ];
    }

    /**
     * Returns a mapping of translated department UIDs to original UIDs.
     */
    private function getDepartmentUidMap(): array
    {
        $queryBuilder = $this->connectionPool
            ->getQueryBuilderForTable(self::DEPARTMENT_TABLE);

        $queryBuilder->getRestrictions()->removeAll();

        $departments = $queryBuilder
            ->select('uid', 'l10n_parent')
            ->from(self::DEPARTMENT_TABLE)
            ->where(
                $queryBuilder->expr()->gt(
                    'sys_language_uid',
                    $queryBuilder->createNamedParameter(
                        0,
                        \Doctrine\DBAL\ParameterType::INTEGER
                    )
                ),
                $queryBuilder->expr()->gt(
                    'l10n_parent',
                    $queryBuilder->createNamedParameter(
                        0,
                        \Doctrine\DBAL\ParameterType::INTEGER
                    )
                )
            )
            ->executeQuery()
            ->fetchAllAssociative();

        $uidMap = [];

        foreach ($departments as $department) {
            $uidMap[(int)$department['uid']] =
                (int)$department['l10n_parent'];
        }

        return $uidMap;
    }

    /**
     * Normalizes department UIDs while preserving their configured order.
     */
    private function normalizeDepartmentOrder(
        string $departmentOrder,
        array $uidMap
    ): string {
        if (trim($departmentOrder) === '') {
            return $departmentOrder;
        }

        $normalizedUids = [];

        foreach (explode(',', $departmentOrder) as $value) {
            $value = trim($value);

            if (!ctype_digit($value) || (int)$value <= 0) {
                return $departmentOrder;
            }

            $uid = (int)$value;
            $originalUid = $uidMap[$uid] ?? $uid;

            $normalizedUids[] = $originalUid;
        }

        return implode(',', array_unique($normalizedUids));
    }

    /**
     * Migrates the department order in a FlexForm XML configuration.
     */
    private function migrateFlexForm(
        string $flexForm,
        array $uidMap
    ): string {
        if (trim($flexForm) === '') {
            return $flexForm;
        }

        $document = new \DOMDocument();

        if (!$document->loadXML(
            $flexForm,
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
        )) {
            return $flexForm;
        }

        $xpath = new \DOMXPath($document);

        $nodes = $xpath->query(
            '/T3FlexForms/data/sheet[@index="sDisplay"]'
            . '/language[@index="lDEF"]'
            . '/field[@index="settings.departmentOrder"]'
            . '/value[@index="vDEF"]'
        );

        if ($nodes === false) {
            return $flexForm;
        }

        $changed = false;

        foreach ($nodes as $node) {
            $currentValue = $node->textContent;

            $normalizedValue = $this->normalizeDepartmentOrder(
                $currentValue,
                $uidMap
            );

            if ($currentValue !== $normalizedValue) {
                $node->textContent = $normalizedValue;
                $changed = true;
            }
        }

        if (!$changed) {
            return $flexForm;
        }

        return $document->saveXML() ?: $flexForm;
    }

    /**
     * Returns existing plugin configurations relevant to the migration.
     */
    private function getPluginRecords(): array
    {
        $queryBuilder = $this->connectionPool
            ->getQueryBuilderForTable('tt_content');

        // Include hidden, localized and workspace plugin records.
        // Deleted records are excluded explicitly below.
        $queryBuilder->getRestrictions()->removeAll();

        return $queryBuilder
            ->select('uid', 'pi_flexform')
            ->from('tt_content')
            ->where(
                $queryBuilder->expr()->in(
                    'CType',
                    $queryBuilder->createNamedParameter(
                        self::PLUGIN_TYPES,
                        \Doctrine\DBAL\ArrayParameterType::STRING
                    )
                ),
                $queryBuilder->expr()->eq(
                    'deleted',
                    $queryBuilder->createNamedParameter(
                        0,
                        \Doctrine\DBAL\ParameterType::INTEGER
                    )
                )
            )
            ->executeQuery()
            ->fetchAllAssociative();
    }
}