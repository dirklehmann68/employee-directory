<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\EventListener;

use DirkLehmann\EmployeeDirectory\Service\EmployeeCanonicalContext;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Seo\Event\ModifyUrlForCanonicalTagEvent;

final readonly class ModifyEmployeeCanonicalUrl
{
    public function __construct(
        private EmployeeCanonicalContext $employeeCanonicalContext
    ) {
    }

    #[AsEventListener(
        identifier: 'employee-directory/modify-canonical-url',
        event: ModifyUrlForCanonicalTagEvent::class
    )]
    public function __invoke(ModifyUrlForCanonicalTagEvent $event): void
    {
        if (
            $event->getCanonicalGenerationDisabledException() !== null
            || $event->getUrl() === ''
        ) {
            return;
        }

        $request = $event->getRequest();
        $routing = $request->getAttribute('routing');

        if (!$routing instanceof PageArguments) {
            return;
        }

        $employeeUid = $this->employeeCanonicalContext
            ->getEmployeeUid($routing);

        $pluginName = $this->employeeCanonicalContext
            ->getPluginName($routing);

        if ($employeeUid === null || $pluginName === null) {
            return;
        }

        $pageInformation = $request->getAttribute(
            'frontend.page.information'
        );

        if ($pageInformation === null) {
            return;
        }

        $pageRecord = $pageInformation->getPageRecord();

        if (trim((string)($pageRecord['canonical_link'] ?? '')) !== '') {
            return;
        }

        if (
            $pageInformation->getId()
            !== $pageInformation->getContentFromPid()
        ) {
            return;
        }

        $pluginNamespace = match ($pluginName) {
            "EmployeeList" => "tx_employeedirectory_employeelist",
            "EmployeeDetail" => "tx_employeedirectory_employeedetail",
            default => null,
        };

        if ($pluginNamespace === null) {
            return;
        }

        $pageInformation = clone $pageInformation;
        $pageInformation->setMountPoint("");
        $request = $request->withAttribute(
            "frontend.page.information",
            $pageInformation
        );

        $cObj = GeneralUtility::makeInstance(ContentObjectRenderer::class);
        $cObj->setRequest($request);
        $cObj->start($pageInformation->getPageRecord(), "pages");

        $url = $cObj->createUrl([
            "parameter" => $pageInformation->getId() . "," . $routing->getPageType(),
            "forceAbsoluteUrl" => true,
            "language" => "current",
            "queryParameters" => [
                $pluginNamespace => [
                    "action" => "show",
                    "controller" => "Employee",
                    "employee" => $employeeUid,
                ],
            ],
        ]);

        if ($url !== "") {
            $event->setUrl($url);
        }
    }
}
