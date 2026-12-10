<?php

namespace DirkLehmann\EmployeeDirectory\Domain\Repository;

use TYPO3\CMS\Extbase\Persistence\Repository;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class DepartmentRepository extends Repository
{
    private array $originalUidCache = [];
    protected $defaultOrderings = [
        'title' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_ASCENDING,
    ];

    /**
     * Resolves a translated department UID to its original UID.
     */
    public function resolveOriginalUid(int $uid): int
    {
        if ($uid <= 0) {
            return $uid;
        }
        // Reuse previously resolved department UIDs.
        if (isset($this->originalUidCache[$uid])) {
            return $this->originalUidCache[$uid];
        }

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable(
                'tx_employeedirectory_domain_model_department'
            );

        $department = $queryBuilder
            ->select('uid', 'sys_language_uid', 'l10n_parent')
            ->from('tx_employeedirectory_domain_model_department')
            ->where(
                $queryBuilder->expr()->eq(
                    'uid',
                    $queryBuilder->createNamedParameter(
                        $uid,
                        \Doctrine\DBAL\ParameterType::INTEGER
                    )
                )
            )
            ->executeQuery()
            ->fetchAssociative();

        if (
            $department !== false
            && (int)$department['sys_language_uid'] > 0
            && (int)$department['l10n_parent'] > 0
        ) {
            $this->originalUidCache[$uid] =
                (int)$department['l10n_parent'];
        } else {
            $this->originalUidCache[$uid] = $uid;
        }

        return $this->originalUidCache[$uid];
    }
}