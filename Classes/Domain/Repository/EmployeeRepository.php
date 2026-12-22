<?php

namespace DirkLehmann\EmployeeDirectory\Domain\Repository;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Repository;
use DirkLehmann\EmployeeDirectory\Service\AlphabetService;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Core\Context\LanguageAspect;

class EmployeeRepository extends Repository
{
    protected $defaultOrderings = [
        'lastName' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_ASCENDING,
        'firstName' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_ASCENDING,
    ];

    /**
     * Resolves an accessible employee UID to its original record UID.
     */
    public function resolveOriginalUid(int $uid): ?int
    {
        if ($uid <= 0) {
            return null;
        }

        $table = 'tx_employeedirectory_domain_model_employee';

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable($table);

        $queryBuilder->setRestrictions(
            GeneralUtility::makeInstance(FrontendRestrictionContainer::class)
        );

        $record = $queryBuilder
            ->select('uid', 'sys_language_uid', 'l10n_parent')
            ->from($table)
            ->where(
                $queryBuilder->expr()->eq(
                    'uid',
                    $queryBuilder->createNamedParameter($uid, \TYPO3\CMS\Core\Database\Connection::PARAM_INT)
                )
            )
            ->executeQuery()
            ->fetchAssociative();

        if ($record === false) {
            return null;
        }

        if (
            (int)$record['sys_language_uid'] > 0
            && (int)$record['l10n_parent'] > 0
        ) {
            $originalUid = (int)$record['l10n_parent'];

            $originalQueryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
                ->getQueryBuilderForTable($table);

            $originalQueryBuilder->setRestrictions(
                GeneralUtility::makeInstance(FrontendRestrictionContainer::class)
            );

            $originalRecord = $originalQueryBuilder
                ->select('uid')
                ->from($table)
                ->where(
                    $originalQueryBuilder->expr()->eq(
                        'uid',
                        $originalQueryBuilder->createNamedParameter(
                            $originalUid,
                            \TYPO3\CMS\Core\Database\Connection::PARAM_INT
                        )
                    ),
                    $originalQueryBuilder->expr()->eq('sys_language_uid', 0),
                    $originalQueryBuilder->expr()->eq('l10n_parent', 0)
                )
                ->executeQuery()
                ->fetchAssociative();

            return $originalRecord !== false ? $originalUid : null;
        }

        return (int)$record['uid'];
    }


    /**
     * Resolves an employee profile in the current language context.
     */
    public function findProfileByOriginalUid(
        int $originalUid
    ): ?\DirkLehmann\EmployeeDirectory\Domain\Model\Employee {
        if ($originalUid <= 0) {
            return null;
        }

        return $this->createProfileQuery($originalUid)
            ->execute()
            ->getFirst();
    }

    /**
     * Returns the employee profile data for a specific language context.
     *
     * @return array<string, mixed>|null
     */
    public function findProfileDataForLanguage(
        int $originalUid,
        LanguageAspect $languageAspect,
    ): ?array {
        if ($originalUid <= 0) {
            return null;
        }

        $query = $this->createProfileQuery($originalUid);

        $query->getQuerySettings()->setLanguageAspect(
            $languageAspect
        );

        $rows = $query->execute(true);

        return $rows[0] ?? null;
    }

    private function createProfileQuery(int $originalUid): QueryInterface
    {
        $table = 'tx_employeedirectory_domain_model_employee';

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable($table);

        $queryBuilder->setRestrictions(
            GeneralUtility::makeInstance(FrontendRestrictionContainer::class)
        );

        $translationUids = $queryBuilder
            ->select('uid')
            ->from($table)
            ->where(
                $queryBuilder->expr()->eq(
                    'l10n_parent',
                    $queryBuilder->createNamedParameter(
                        $originalUid,
                        \TYPO3\CMS\Core\Database\Connection::PARAM_INT
                    )
                ),
                $queryBuilder->expr()->gt('sys_language_uid', 0)
            )
            ->executeQuery()
            ->fetchFirstColumn();

        $uids = array_unique([
            $originalUid,
            ...array_map('intval', $translationUids),
        ]);

        $query = $this->createQuery();

        $query->getQuerySettings()->setRespectStoragePage(false);
        $query->getQuerySettings()->setRespectSysLanguage(true);

        $query->matching(
            $query->in('uid', $uids)
        );

        return $query;
    }

    public function findFiltered(
        string $name = '',
        int $jobFunction = 0,
        int $department = 0,
        string $initial = '',
        string $locale = 'de_DE'
    ): array {
        $query = $this->createQuery();
        $constraints = [];

        if ($jobFunction > 0) {
            $constraints[] = $query->equals('jobFunction', $jobFunction);
        }

        if ($department > 0) {
            $constraints[] = $query->equals('department', $department);
        }

        if ($constraints !== []) {
            $query->matching(
                $query->logicalAnd(...$constraints)
            );
        }

        $employees = $query->execute()->toArray();

        $alphabetService = new AlphabetService();

        // Fehlertolerante Suche in lokalisierten Nachnamen.
        if (trim($name) !== '') {
            $employees = array_values(array_filter(
                $employees,
                static fn ($employee): bool =>
                    $alphabetService->matchesName(
                        $employee->getLastName(),
                        $name
                    )
            ));
        }

        if ($initial === '') {
            return $employees;
        }

        return array_values(array_filter(
            $employees,
            static fn ($employee): bool =>
                $alphabetService->getInitial(
                    $employee->getLastName(),
                    $locale
                ) === $initial
        ));
    }

    public function findUsedDepartmentIds(): array
    {
        $ids = [];

        foreach ($this->findAll() as $employee) {
            $department = $employee->getDepartment();

            if ($department !== null) {
                $ids[$department->getUid()] = true;
            }
        }

        return array_keys($ids);
    }

    public function findUsedJobFunctionIds(): array
    {
        $ids = [];

        foreach ($this->findAll() as $employee) {
            $jobFunction = $employee->getJobFunction();

            if ($jobFunction !== null) {
                $ids[$jobFunction->getUid()] = true;
            }
        }

        return array_keys($ids);
    }

    public function findAvailableInitials(
        string $name = '',
        int $jobFunction = 0,
        int $department = 0,
        string $locale = 'de_DE'
    ): array {
        $employees = $this->findFiltered(
            $name,
            $jobFunction,
            $department,
            '',
            $locale
        );

        $alphabetService = new AlphabetService();
        $initials = [];

        foreach ($employees as $employee) {
            $initial = $alphabetService->getInitial(
                $employee->getLastName(),
                $locale
            );

            if ($initial !== '') {
                $initials[$initial] = true;
            }
        }

        return $initials;
    }
}