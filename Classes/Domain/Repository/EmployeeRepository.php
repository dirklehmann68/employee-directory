<?php

namespace DirkLehmann\EmployeeDirectory\Domain\Repository;

use TYPO3\CMS\Extbase\Persistence\Repository;
use DirkLehmann\EmployeeDirectory\Service\AlphabetService;

class EmployeeRepository extends Repository
{
    protected $defaultOrderings = [
        'lastName' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_ASCENDING,
        'firstName' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_ASCENDING,
    ];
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