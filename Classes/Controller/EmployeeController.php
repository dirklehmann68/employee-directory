<?php

namespace DirkLehmann\EmployeeDirectory\Controller;

use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use DirkLehmann\EmployeeDirectory\Domain\Repository\EmployeeRepository;
use DirkLehmann\EmployeeDirectory\Domain\Repository\JobFunctionRepository;
use DirkLehmann\EmployeeDirectory\Domain\Repository\DepartmentRepository;
use DirkLehmann\EmployeeDirectory\Domain\Model\Employee;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;
use TYPO3\CMS\Frontend\Typolink\LinkFactory;
use TYPO3\CMS\Core\Cache\CacheTag;

class EmployeeController extends ActionController
{
    public function __construct(
        private readonly EmployeeRepository $employeeRepository,
        private readonly JobFunctionRepository $jobFunctionRepository,
        private readonly DepartmentRepository $departmentRepository,
        private readonly \DirkLehmann\EmployeeDirectory\Service\EmployeeCacheLifetimeService $employeeCacheLifetimeService
    ) {
    }

    public function listAction(
        string $initial = '',
        string $name = '',
        int $jobFunction = 0,
        int $department = 0
    ): ResponseInterface
    {

        $cacheCollector = $this->request->getAttribute('frontend.cache.collector');

        if ($cacheCollector !== null) {
            $cacheCollector->addCacheTags(
                new CacheTag('tx_employeedirectory_domain_model_employee'),
                new CacheTag('tx_employeedirectory_domain_model_jobfunction'),
                new CacheTag('tx_employeedirectory_domain_model_department')
            );

            $scope = $this->employeeCacheLifetimeService->getStorageScope(
                $this->employeeRepository
            );

            $storagePageIds = $this->employeeCacheLifetimeService->resolveStoragePageIds(
                $scope['respectStoragePage'],
                $scope['storagePageIds']
            );

            $currentTimestamp = (int)$GLOBALS['ACCESS_TIME'];
            $nextTransition = $this->employeeCacheLifetimeService->findNextTransition(
                $storagePageIds,
                $currentTimestamp
            );

            if ($nextTransition !== null && $nextTransition > $currentTimestamp) {
                $cacheCollector->restrictMaximumLifetime(
                    $nextTransition - $currentTimestamp + 1
                );
            }
        }

        if ($name !== '' || $jobFunction > 0 || $department > 0 || $initial !== '') {
            $employees = $this->employeeRepository->findFiltered(
                $name,
                $jobFunction,
                $department,
                $initial
            );
        } else {
            $employees = $this->employeeRepository->findAll();
        }

        $letters = range('A', 'Z');
        $availableInitials = $this->employeeRepository->findAvailableInitials(
            $name,
            $jobFunction,
            $department
        );
        $usedJobFunctionIds = $this->employeeRepository->findUsedJobFunctionIds();
        $usedDepartmentIds = $this->employeeRepository->findUsedDepartmentIds();

        $jobFunctions = [];
        foreach ($this->jobFunctionRepository->findAll() as $functionItem) {
            if (in_array($functionItem->getUid(), $usedJobFunctionIds, true)) {
                $jobFunctions[] = $functionItem;
            }
        }

        $departments = [];
        foreach ($this->departmentRepository->findAll() as $departmentItem) {
            if (in_array($departmentItem->getUid(), $usedDepartmentIds, true)) {
                $departments[] = $departmentItem;
            }
        }

        // Prepare department groups from the already filtered employees.
        // The original employee collection and its ordering remain unchanged.
        $departmentGroupsByUid = [];
        $employeesWithoutDepartment = [];

        foreach ($employees as $employeeItem) {
            $employeeDepartment = $employeeItem->getDepartment();

            if ($employeeDepartment === null) {
                $employeesWithoutDepartment[] = $employeeItem;
                continue;
            }

            $departmentUid = $employeeDepartment->getUid();
            if (!isset($departmentGroupsByUid[$departmentUid])) {
                $departmentGroupsByUid[$departmentUid] = [
                    'title' => $employeeDepartment->getTitle(),
                    'department' => $employeeDepartment,
                    'employees' => [],
                ];
            }

            $departmentGroupsByUid[$departmentUid]['employees'][] = $employeeItem;
        }

        // Individuelle Abteilungsreihenfolge aus den FlexForm-Einstellungen lesen.
        $departmentOrder = $this->settings['departmentOrder'] ?? '';

        // Gespeicherte Abteilungs-UIDs in eine Reihenfolge umwandeln.
        $orderedDepartmentIds = array_values(array_filter(
            array_map('intval', explode(',', (string)$departmentOrder)),
            static fn (int $uid): bool => $uid > 0
        ));

        $departmentPositions = array_flip($orderedDepartmentIds);

        // Abteilungen nach individueller Reihenfolge sortieren.
        // Nicht ausgewählte Abteilungen bleiben alphabetisch.
        uksort(
            $departmentGroupsByUid,
            static function (int|string $uidA, int|string $uidB) use (
                $departmentPositions,
                $departmentGroupsByUid
            ): int {
                $positionA = $departmentPositions[(int)$uidA] ?? PHP_INT_MAX;
                $positionB = $departmentPositions[(int)$uidB] ?? PHP_INT_MAX;

                if ($positionA !== $positionB) {
                    return $positionA <=> $positionB;
                }

                return strnatcasecmp(
                    $departmentGroupsByUid[$uidA]['title'],
                    $departmentGroupsByUid[$uidB]['title']
                );
            }
        );

        $departmentGroups = array_values($departmentGroupsByUid);

        if ($employeesWithoutDepartment !== []) {
            $departmentGroups[] = [
                'title' => LocalizationUtility::translate(
                    'list.withoutDepartment',
                    'EmployeeDirectory'
                ) ?? 'Without department',
                'employees' => $employeesWithoutDepartment,
            ];
        }
        // Create a flat employee list in the configured department order.
        $prioritizedEmployees = [];

        foreach ($departmentGroups as $group) {
            foreach ($group['employees'] as $employeeItem) {
                $prioritizedEmployees[] = $employeeItem;
            }
        }

        $this->view->assign('prioritizedEmployees', $prioritizedEmployees);
        $this->view->assign('departmentGroups', $departmentGroups);
        $this->view->assign('letters', $letters);
        $this->view->assign('availableInitials', $availableInitials);
        $this->view->assign('employees', $employees);
        $this->view->assign('selectedInitial', $initial);
        $this->view->assign('selectedName', $name);
        $this->view->assign('jobFunctions', $jobFunctions);
        $this->view->assign('selectedJobFunction', $jobFunction);
        $this->view->assign('departments', $departments);
        $this->view->assign('selectedDepartment', $department);
        $this->view->assign(
            'isStandaloneList',
            $this->request->getPluginName() === 'EmployeeListOnly'
        );

        return $this->htmlResponse();
    }

    public function showAction(int $employee): ResponseInterface
    {
        $cacheCollector = $this->request->getAttribute('frontend.cache.collector');

        if ($cacheCollector !== null) {
            $cacheCollector->addCacheTags(
                new CacheTag('tx_employeedirectory_domain_model_employee'),
                new CacheTag('tx_employeedirectory_domain_model_jobfunction'),
                new CacheTag('tx_employeedirectory_domain_model_department')
            );
        }

        $employee = $this->employeeRepository->findByUid($employee);

        if ($employee === null) {
            $response = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(
                \TYPO3\CMS\Frontend\Controller\ErrorController::class
            )->pageNotFoundAction(
                $this->request,
                'Das angeforderte Mitarbeiterprofil konnte nicht gefunden werden.'
            );

            throw new \TYPO3\CMS\Core\Http\PropagateResponseException(
                $response,
                1761292800
            );
        }

        if ($employee->getDetailPage() !== '') {
            $linkFactory = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(
                LinkFactory::class
            );

            $targetUrl = $linkFactory
                ->createUri($employee->getDetailPage())
                ->getUrl();

            return $this->redirectToUri($targetUrl, 0, 301);
        }

        $this->view->assign('employee', $employee);

        $this->view->assign(
            'isStandaloneDetail',
            $this->request->getPluginName() === 'EmployeeDetail'
        );

        return $this->htmlResponse();
    }

    public function filterAction(
        string $name = '',
        int $jobFunction = 0,
        int $department = 0,
        string $initial = ''
    ): ResponseInterface
    {
        $name = trim($name);

        return $this->redirect(
            'list',
            arguments: [
                'name' => $name,
                'jobFunction' => $jobFunction,
                'department' => $department,
                'initial' => $initial,
            ]
        );
    }
}