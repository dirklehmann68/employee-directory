<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\EventListener;

use DirkLehmann\EmployeeDirectory\Domain\Repository\EmployeeRepository;
use DirkLehmann\EmployeeDirectory\Service\EmployeeCanonicalContext;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Frontend\Event\ModifyHrefLangTagsEvent;
use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Context\LanguageAspectFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

#[AsEventListener(
    identifier: 'employee-directory/modify-hreflang-tags',
    after: 'typo3-seo/hreflangGenerator',
)]
final readonly class ModifyEmployeeHrefLangTags
{
    public function __construct(
        private EmployeeCanonicalContext $employeeCanonicalContext,
        private EmployeeRepository $employeeRepository,
    ) {}

    public function __invoke(ModifyHrefLangTagsEvent $event): void
    {
        $hrefLangs = $event->getHrefLangs();

        if ($hrefLangs === []) {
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

        if ($pageInformation->getId() !== $pageInformation->getContentFromPid()) {
            return;
        }

        $site = $request->getAttribute('site');
        $currentLanguage = $request->getAttribute('language');

        if (
            !$site instanceof Site
            || !$currentLanguage instanceof SiteLanguage
        ) {
            return;
        }

        $availableLanguages = [];

        foreach ($site->getLanguages() as $siteLanguage) {
            $hreflang = $siteLanguage->getHreflang();

            if ($hreflang === '' || !isset($hrefLangs[$hreflang])) {
                continue;
            }

            $languageId = $siteLanguage->getLanguageId();

            $languageAspect = LanguageAspectFactory::createFromSiteLanguage(
                $siteLanguage
            );

            $profileData = $this->employeeRepository
                ->findProfileDataForLanguage(
                    $employeeUid,
                    $languageAspect
                );

            if ($profileData === null) {
                continue;
            }

            if ((int)$profileData['sys_language_uid'] !== $languageId) {
                continue;
            }

            if (trim((string)($profileData['detail_page'] ?? '')) !== '') {
                continue;
            }

            $availableLanguages[$hreflang] = $siteLanguage;
        }

        $currentHreflang = $currentLanguage->getHreflang();

        if (
            !isset($availableLanguages[$currentHreflang])
            || count($availableLanguages) < 2
        ) {
            $event->setHrefLangs([]);
            return;
        }

        $pluginNamespace = match ($pluginName) {
            'EmployeeList' => 'tx_employeedirectory_employeelist',
            'EmployeeDetail' => 'tx_employeedirectory_employeedetail',
            default => null,
        };

        if ($pluginNamespace === null) {
            return;
        }

        $linkPageInformation = clone $pageInformation;
        $linkPageInformation->setMountPoint('');

        $linkRequest = $request->withAttribute(
            'frontend.page.information',
            $linkPageInformation
        );

        $contentObjectRenderer = GeneralUtility::makeInstance(
            ContentObjectRenderer::class
        );

        $contentObjectRenderer->setRequest($linkRequest);
        $contentObjectRenderer->start($pageRecord, 'pages');

        $employeeHrefLangs = [];

        foreach ($availableLanguages as $hreflang => $siteLanguage) {
            $url = $contentObjectRenderer->createUrl([
                'parameter' => $pageInformation->getId()
                    . ',' . $routing->getPageType(),
                'forceAbsoluteUrl' => true,
                'language' => (string)$siteLanguage->getLanguageId(),
                'queryParameters' => [
                    $pluginNamespace => [
                        'action' => 'show',
                        'controller' => 'Employee',
                        'employee' => $employeeUid,
                    ],
                ],
            ]);

            if ($url !== '') {
                $employeeHrefLangs[$hreflang] = $url;
            }
        }

        if (
            !isset($employeeHrefLangs[$currentHreflang])
            || count($employeeHrefLangs) < 2
        ) {
            $event->setHrefLangs([]);
            return;
        }

        $defaultHreflang = $site->getDefaultLanguage()->getHreflang();

        if (
            isset($hrefLangs['x-default'])
            && isset($employeeHrefLangs[$defaultHreflang])
        ) {
            $employeeHrefLangs['x-default'] =
                $employeeHrefLangs[$defaultHreflang];
        }

        $event->setHrefLangs($employeeHrefLangs);
    }
}
