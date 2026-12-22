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
use DirkLehmann\EmployeeDirectory\Service\AlphabetService;
use DirkLehmann\EmployeeDirectory\Service\PageContentRenderingService;
use DirkLehmann\EmployeeDirectory\Service\EmployeeCanonicalContext;
use DirkLehmann\EmployeeDirectory\PageTitle\EmployeePageTitleProvider;
use TYPO3\CMS\Core\Cache\CacheDataCollectorInterface;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

class EmployeeController extends ActionController
{
    public function __construct(
        private readonly EmployeeRepository $employeeRepository,
        private readonly JobFunctionRepository $jobFunctionRepository,
        private readonly DepartmentRepository $departmentRepository,
        private readonly \DirkLehmann\EmployeeDirectory\Service\EmployeeCacheLifetimeService $employeeCacheLifetimeService,
        private readonly AlphabetService $alphabetService,
        private readonly PageContentRenderingService $pageContentRenderingService,
        private readonly EmployeePageTitleProvider $employeePageTitleProvider,
        private readonly EmployeeCanonicalContext $employeeCanonicalContext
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

        $siteLanguage = $this->request->getAttribute('language');
        $locale = $siteLanguage->getLocale()->getName();
        $collator = $this->alphabetService->createCollator($locale);

        if ($name !== '' || $jobFunction > 0 || $department > 0 || $initial !== '') {
            $employees = $this->employeeRepository->findFiltered(
                $name,
                $jobFunction,
                $department,
                $initial,
                $locale
            );
        } else {
            $employees = $this->employeeRepository->findAll()->toArray();
        }

        $employees = $this->alphabetService->sortEmployees(
            $employees,
            $locale
        );

        $standardLetters = $this->alphabetService->getAlphabet($locale);
        $letters = $standardLetters;
        $availableInitials = $this->employeeRepository->findAvailableInitials(
            $name,
            $jobFunction,
            $department,
            $locale
        );
        // Aktiven Alphabetfilter auch ohne Treffer sichtbar halten.
        $navigationInitials = $availableInitials;

        if ($initial !== '') {
            $navigationInitials[$initial] = true;
        }

        $letters = $this->alphabetService->extendAlphabet(
            $letters,
            $navigationInitials,
            $locale
        );
        $additionalLetters = array_values(
            array_diff($letters, $standardLetters)
        );
        $usedJobFunctionIds = $this->employeeRepository->findUsedJobFunctionIds();
        $usedDepartmentIds = $this->employeeRepository->findUsedDepartmentIds();

        $jobFunctions = [];
        foreach ($this->jobFunctionRepository->findAll() as $functionItem) {
            if (in_array($functionItem->getUid(), $usedJobFunctionIds, true)) {
                $jobFunctions[] = $functionItem;
            }
        }
        // Sort job functions according to the current language.
        usort(
            $jobFunctions,
            static fn ($a, $b): int =>
                $collator->compare($a->getTitle(), $b->getTitle()) ?: 0
        );

        $departments = [];
        foreach ($this->departmentRepository->findAll() as $departmentItem) {
            if (in_array($departmentItem->getUid(), $usedDepartmentIds, true)) {
                $departments[] = $departmentItem;
            }
        }
        // Sort departments according to the current language.
        usort(
            $departments,
            static fn ($a, $b): int =>
                $collator->compare($a->getTitle(), $b->getTitle()) ?: 0
        );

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

            $departmentUid = $this->departmentRepository->resolveOriginalUid(
                (int)$employeeDepartment->getUid()
            );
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

        // Normalize previously stored translated department UIDs.
        $orderedDepartmentIds = array_values(array_unique(
            array_map(
                fn (int $uid): int =>
                    $this->departmentRepository->resolveOriginalUid($uid),
                $orderedDepartmentIds
            )
        ));

        $departmentPositions = array_flip($orderedDepartmentIds);

        // Abteilungen nach individueller Reihenfolge sortieren.
        // Nicht ausgewählte Abteilungen bleiben alphabetisch.
        uksort(
            $departmentGroupsByUid,
            static function (int|string $uidA, int|string $uidB) use (
                $departmentPositions,
                $departmentGroupsByUid,
                $collator
            ): int {
                $positionA = $departmentPositions[(int)$uidA] ?? PHP_INT_MAX;
                $positionB = $departmentPositions[(int)$uidB] ?? PHP_INT_MAX;

                if ($positionA !== $positionB) {
                    return $positionA <=> $positionB;
                }

                return $collator->compare(
                    $departmentGroupsByUid[$uidA]['title'],
                    $departmentGroupsByUid[$uidB]['title']
                ) ?: 0;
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
        $this->view->assign('additionalLetters', $additionalLetters);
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

    public function showAction(int $employee = 0): ResponseInterface
    {
        $cacheCollector = $this->request->getAttribute('frontend.cache.collector');

        if ($cacheCollector !== null) {
            $cacheCollector->addCacheTags(
                new CacheTag('tx_employeedirectory_domain_model_employee'),
                new CacheTag('tx_employeedirectory_domain_model_jobfunction'),
                new CacheTag('tx_employeedirectory_domain_model_department')
            );
        }

        $originalEmployeeUid = $this->employeeRepository
            ->resolveOriginalUid($employee);

        $employee = $originalEmployeeUid !== null
            ? $this->employeeRepository->findProfileByOriginalUid(
                $originalEmployeeUid
            )
            : null;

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

        // Consider scheduled visibility changes of the employee and its translations.
        if ($cacheCollector !== null) {
            $currentTimestamp = (int)$GLOBALS['ACCESS_TIME'];

            $nextTransition = $this->employeeCacheLifetimeService->findNextTransition(
                null,
                $currentTimestamp,
                $originalEmployeeUid
            );

            if ($nextTransition !== null && $nextTransition > $currentTimestamp) {
                $cacheCollector->restrictMaximumLifetime(
                    $nextTransition - $currentTimestamp
                );
            }
        }

        // Provide the validated employee profile for canonical URL generation.
        $routing = $this->request->getAttribute("routing");

        if ($routing instanceof PageArguments) {
            $this->employeeCanonicalContext->setProfile(
                $routing,
                $originalEmployeeUid,
                $this->request->getPluginName()
            );
        }

        // Set the individual employee page title.
        $this->employeePageTitleProvider->setTitle(
            trim($employee->getFirstName() . " " . $employee->getLastName())
        );

        // Resolve the content displayed in the employee detail view.
        $renderedPageContent = null;
        $showDescription = !$employee->getUsePageContent();

        if ($employee->getUsePageContent()) {
            $contentObjectRenderer = $this->request->getAttribute(
                'currentContentObject'
            );

            if (
                !$contentObjectRenderer instanceof ContentObjectRenderer
                || !$cacheCollector instanceof CacheDataCollectorInterface
            ) {
                throw new \RuntimeException(
                    'Required frontend rendering context is missing.'
                );
            }

            $renderedPageContent = $this->pageContentRenderingService->render(
                $employee->getContentPage(),
                $contentObjectRenderer,
                $this->request,
                GeneralUtility::makeInstance(Context::class),
                $cacheCollector,
                (int)$GLOBALS['SIM_ACCESS_TIME'],
                (int)$GLOBALS['SIM_EXEC_TIME']
            );

            $showDescription = $renderedPageContent === null
                && $employee->getContentFallback();
        }

        $this->view->assign('renderedPageContent', $renderedPageContent);
        $this->view->assign('showDescription', $showDescription);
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