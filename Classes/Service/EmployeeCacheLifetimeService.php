<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\Service;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Schema\TcaSchemaFactory;
use TYPO3\CMS\Core\Schema\Capability\RootLevelCapability;
use TYPO3\CMS\Core\Schema\Capability\TcaSchemaCapability;
use TYPO3\CMS\Extbase\Persistence\Generic\Exception\InconsistentQuerySettingsException;

final class EmployeeCacheLifetimeService
{
    public function __construct(
        private readonly ConnectionPool $connectionPool,
        private readonly TcaSchemaFactory $tcaSchemaFactory,
    ) {}

    /**
     * @return array{respectStoragePage: bool, storagePageIds: int[]}
     */
    public function getStorageScope(
        \DirkLehmann\EmployeeDirectory\Domain\Repository\EmployeeRepository $repository,
    ): array {
        $settings = $repository->createQuery()->getQuerySettings();

        return [
            'respectStoragePage' => $settings->getRespectStoragePage(),
            'storagePageIds' => $settings->getStoragePageIds(),
        ];
    }

    /**
     * @return int[]|null null means no PID restriction
     */
    public function resolveStoragePageIds(
        bool $respectStoragePage,
        array $storagePageIds,
    ): ?array {
        if (!$respectStoragePage) {
            return null;
        }

        $table = 'tx_employeedirectory_domain_model_employee';
        if (!$this->tcaSchemaFactory->has($table)) {
            throw new \LogicException('Employee TCA schema is unavailable.');
        }

        $capability = $this->tcaSchemaFactory->get($table)
            ->getCapability(TcaSchemaCapability::RestrictionRootLevel);

        switch ($capability->getRootLevelType()) {
            case RootLevelCapability::TYPE_ONLY_ON_ROOTLEVEL:
                $storagePageIds = [0];
                break;

            case RootLevelCapability::TYPE_BOTH:
                $storagePageIds[] = 0;
                break;

            case RootLevelCapability::TYPE_ONLY_ON_PAGES:
                if ($storagePageIds === []) {
                    throw new InconsistentQuerySettingsException(
                        'Missing storage page ids.',
                        1365779762
                    );
                }
                break;

            default:
                throw new \LogicException('Unsupported employee root-level type.');
        }

        return array_values(array_unique(array_map('intval', $storagePageIds)));
    }

    /**
     * @param int[]|null $storagePageIds null means no PID restriction
     */
    public function findNextTransition(
        ?array $storagePageIds,
        int $currentTimestamp,
        ?int $originalEmployeeUid = null,
    ): ?int {
        if ($storagePageIds === []) {
            return null;
        }

        $table = 'tx_employeedirectory_domain_model_employee';
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);

        $queryBuilder->getRestrictions()
            ->removeByType(\TYPO3\CMS\Core\Database\Query\Restriction\StartTimeRestriction::class)
            ->removeByType(\TYPO3\CMS\Core\Database\Query\Restriction\EndTimeRestriction::class);

        foreach (['starttime', 'endtime'] as $field) {
            $quotedField = $queryBuilder->quoteIdentifier($field);
            $now = $queryBuilder->createNamedParameter(
                $currentTimestamp,
                \TYPO3\CMS\Core\Database\Connection::PARAM_INT,
            );

            $queryBuilder->addSelectLiteral(
                'MIN(CASE WHEN ' . $quotedField . ' > ' . $now
                . ' THEN ' . $quotedField . ' ELSE NULL END) AS '
                . $quotedField
            );
        }

        $queryBuilder->from($table);

        if ($storagePageIds !== null) {
            $pidConditions = [];
            foreach (array_unique($storagePageIds) as $pid) {
                $pidConditions[] = $queryBuilder->expr()->eq(
                    'pid',
                    $queryBuilder->createNamedParameter(
                        (int)$pid,
                        \TYPO3\CMS\Core\Database\Connection::PARAM_INT,
                    ),
                );
            }
            $queryBuilder->where(
                $queryBuilder->expr()->or(...$pidConditions),
            );
        }

        if ($originalEmployeeUid !== null) {
            $queryBuilder->andWhere(
                $queryBuilder->expr()->or(
                    $queryBuilder->expr()->eq(
                        'uid',
                        $queryBuilder->createNamedParameter(
                            $originalEmployeeUid,
                            \TYPO3\CMS\Core\Database\Connection::PARAM_INT,
                        ),
                    ),
                    $queryBuilder->expr()->eq(
                        'l10n_parent',
                        $queryBuilder->createNamedParameter(
                            $originalEmployeeUid,
                            \TYPO3\CMS\Core\Database\Connection::PARAM_INT,
                        ),
                    ),
                ),
            );
        }
        $row = $queryBuilder->executeQuery()->fetchAssociative();
        $next = null;

        foreach (['starttime', 'endtime'] as $field) {
            $value = $row[$field] ?? null;
            if ($value !== null && (int)$value > $currentTimestamp) {
                $next = min($next ?? PHP_INT_MAX, (int)$value);
            }
        }

        return $next;
    }
}
