<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\Service;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Cache\CacheDataCollectorInterface;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Context\LanguageAspect;
use TYPO3\CMS\Core\Domain\Access\RecordAccessVoter;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Exception\Page\PageNotFoundException;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\RootlineUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

final class PageContentRenderingService
{
    private const MAX_RENDERING_COUNT = 100;
    private const EXCLUDED_CONTENT_TYPES = [
        'employeedirectory_employeelist',
        'employeedirectory_employeelistonly',
        'employeedirectory_employeedetail',
    ];

    /**
     * Source pages currently being rendered.
     *
     * @var array<int, bool>
     */
    private array $activeSourcePages = [];
    private int $renderingCount = 0;

    public function __construct(
        private readonly PageContentCacheService $pageContentCacheService,
        private readonly PageContentLanguageService $pageContentLanguageService,
        private readonly RecordAccessVoter $recordAccessVoter,
        private readonly SiteFinder $siteFinder,
    ) {}

    /**
     * Render content elements from the selected source page.
     *
     * Return null if no eligible content is available.
     */
    public function render(
        int $sourcePageId,
        ContentObjectRenderer $contentObjectRenderer,
        ServerRequestInterface $request,
        Context $context,
        CacheDataCollectorInterface $cacheCollector,
        int $currentTimestamp,
        int $executionTimestamp,
    ): ?string {
        if ($sourcePageId <= 0) {
            return null;
        }

        $originalRootline = $this->resolveOriginalRootline(
            $sourcePageId,
            $context,
        );

        $rootline = $this->resolveRootline(
            $sourcePageId,
            $context,
        );

        $this->registerCacheDependencies(
            $cacheCollector,
            $sourcePageId,
            array_merge($originalRootline, $rootline),
            $currentTimestamp,
            $executionTimestamp,
        );

        $originalPageRecord = $this->findSourcePageRecord(
            $sourcePageId,
            $originalRootline,
        );

        $sourcePageRecord = $this->findSourcePageRecord(
            $sourcePageId,
            $rootline,
        );

        if ($originalPageRecord === null
            || $sourcePageRecord === null
        ) {
            return null;
        }

        if (!$this->isSupportedPageType($originalPageRecord)
            || !$this->isSupportedPageType($sourcePageRecord)
            || $this->containsBackendUserSection($originalRootline)
            || $this->containsBackendUserSection($rootline)
            || !$this->belongsToCurrentSite($sourcePageId, $request)
            || !$this->isSourcePageAccessible(
                $sourcePageId,
                $originalRootline,
                $context,
            )
            || !$this->isSourcePageAccessible(
                $sourcePageId,
                $rootline,
                $context,
            )
        ) {
            return null;
        }

        $siteLanguage = $request->getAttribute('language');

        if (!$siteLanguage instanceof SiteLanguage) {
            return null;
        }

        $resolvedLanguageAspect = $this->pageContentLanguageService->resolve(
            $originalPageRecord,
            $siteLanguage,
        );

        if ($resolvedLanguageAspect === null) {
            return null;
        }

        $resolvedContext = clone $context;

        $resolvedContext->setAspect(
            'language',
            $resolvedLanguageAspect,
        );

        $resolvedRootline = $this->resolveRootline(
            $sourcePageId,
            $resolvedContext,
        );

        $this->registerCacheDependencies(
            $cacheCollector,
            $sourcePageId,
            $resolvedRootline,
            $currentTimestamp,
            $executionTimestamp,
        );

        $resolvedPageRecord = $this->findSourcePageRecord(
            $sourcePageId,
            $resolvedRootline,
        );

        if ($resolvedPageRecord === null
            || !$this->isSupportedPageType($resolvedPageRecord)
            || $this->containsBackendUserSection($resolvedRootline)
            || !$this->isSourcePageAccessible(
                $sourcePageId,
                $resolvedRootline,
                $resolvedContext,
            )
        ) {
            return null;
        }

        if (!$this->enterSourcePage($sourcePageId)) {
            return '';
        }

        $originalLanguageAspect = $context->getAspect('language');

        try {
            $context->setAspect(
                'language',
                $resolvedLanguageAspect,
            );

            $contentRecords = $this->getContentRecords(
                $sourcePageId,
                $contentObjectRenderer,
            );

            $contentRecords = $this->filterContentRecords(
                $contentRecords,
            );

            if ($contentRecords === []) {
                return null;
            }

            $this->registerContentDependencies(
                $cacheCollector,
                $contentRecords,
            );

            $renderedContent = $this->renderContentRecords(
                $contentRecords,
                $contentObjectRenderer,
                $request,
            );

            return trim($renderedContent) !== ''
                ? $renderedContent
                : null;
        } finally {
            $context->setAspect(
                'language',
                $originalLanguageAspect,
            );

            $this->leaveSourcePage($sourcePageId);
        }
    }

    /**
     * Resolve the source page and its rootline
     * in the current TYPO3 context.
     */
    private function resolveRootline(
        int $sourcePageId,
        Context $context,
    ): array {
        if ($sourcePageId <= 0) {
            return [];
        }

        try {
            return GeneralUtility::makeInstance(
                RootlineUtility::class,
                $sourcePageId,
                '',
                $context,
            )->get();
        } catch (PageNotFoundException) {
            return [];
        }
    }

    /**
     * Resolve the original source page rootline
     * without applying language overlays.
     */
    private function resolveOriginalRootline(
        int $sourcePageId,
        Context $context,
    ): array {
        $sourceContext = clone $context;

        $sourceContext->setAspect(
            'language',
            new LanguageAspect(),
        );

        return $this->resolveRootline(
            $sourcePageId,
            $sourceContext,
        );
    }

    /**
     * Register page and translation dependencies and scheduled
     * visibility transitions before checking content availability.
     */
    private function registerCacheDependencies(
        CacheDataCollectorInterface $cacheCollector,
        int $sourcePageId,
        array $rootline,
        int $currentTimestamp,
        int $executionTimestamp,
    ): void {
        $rootlinePageIds = [$sourcePageId];

        foreach ($rootline as $pageRecord) {
            $rootlinePageIds[] = (int)($pageRecord['uid'] ?? 0);
        }

        $translationRecords = $this->pageContentCacheService
            ->findPageTranslationRecords($rootlinePageIds);

        $dependencyPageIds = $rootlinePageIds;

        foreach ($rootline as $pageRecord) {
            $dependencyPageIds[] = (int)($pageRecord['_LOCALIZED_UID'] ?? 0);
        }

        foreach ($translationRecords as $translationRecord) {
            $dependencyPageIds[] = (int)($translationRecord['uid'] ?? 0);
        }

        $this->pageContentCacheService->registerPageDependencies(
            $cacheCollector,
            $sourcePageId,
            $dependencyPageIds,
        );

        $this->pageContentCacheService->restrictCacheLifetime(
            $cacheCollector,
            $sourcePageId,
            array_merge($rootline, $translationRecords),
            $currentTimestamp,
            $executionTimestamp,
        );
    }

    /**
     * Check access to the source page and inherited
     * access restrictions along its rootline.
     */
    private function isSourcePageAccessible(
        int $sourcePageId,
        array $rootline,
        Context $context,
    ): bool {
        $sourcePageFound = false;

        foreach ($rootline as $pageRecord) {
            $pageId = (int)($pageRecord['uid'] ?? 0);
            $isSourcePage = $pageId === $sourcePageId;

            if ($isSourcePage) {
                $sourcePageFound = true;
            }

            if ($isSourcePage
                || !empty($pageRecord['extendToSubpages'])
            ) {
                if (!$this->recordAccessVoter->accessGranted(
                    'pages',
                    $pageRecord,
                    $context,
                )) {
                    return false;
                }
            }
        }

        return $sourcePageFound;
    }

    /**
     * Check whether the source page type is supported.
     */
    private function isSupportedPageType(array $pageRecord): bool
    {
        return in_array(
            (int)($pageRecord['doktype'] ?? 0),
            [
                PageRepository::DOKTYPE_DEFAULT,
                PageRepository::DOKTYPE_SYSFOLDER,
            ],
            true,
        );
    }

    /**
     * Check whether the rootline contains
     * a restricted backend user section.
     */
    private function containsBackendUserSection(array $rootline): bool
    {
        foreach ($rootline as $pageRecord) {
            if ((int)($pageRecord['doktype'] ?? 0)
                === PageRepository::DOKTYPE_BE_USER_SECTION
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check whether the source page belongs
     * to the current frontend site.
     */
    private function belongsToCurrentSite(
        int $sourcePageId,
        ServerRequestInterface $request,
    ): bool {
        $currentSite = $request->getAttribute('site');

        if (!$currentSite instanceof Site) {
            return false;
        }

        try {
            $sourceSite = $this->siteFinder->getSiteByPageId(
                $sourcePageId,
            );
        } catch (SiteNotFoundException) {
            return false;
        }

        return $sourceSite->getRootPageId()
            === $currentSite->getRootPageId();
    }

    /**
     * Extract the source page record from its rootline.
     */
    private function findSourcePageRecord(
        int $sourcePageId,
        array $rootline,
    ): ?array {
        foreach ($rootline as $pageRecord) {
            if ((int)($pageRecord['uid'] ?? 0) === $sourcePageId) {
                return $pageRecord;
            }
        }

        return null;
    }

    /**
     * Retrieve content elements from the Normal column
     * of the selected source page.
     */
    private function getContentRecords(
        int $sourcePageId,
        ContentObjectRenderer $contentObjectRenderer,
    ): array {
        if ($sourcePageId <= 0) {
            return [];
        }

        return $contentObjectRenderer->getRecords(
            'tt_content',
            [
                'pidInList' => (string)$sourcePageId,
                'where' => 'colPos = 0',
                'orderBy' => 'sorting',
            ],
        );
    }

    /**
     * Exclude Employee Directory plugins from source content
     * to prevent direct recursive rendering.
     */
    private function filterContentRecords(array $contentRecords): array
    {
        return array_values(array_filter(
            $contentRecords,
            static fn (array $record): bool => !in_array(
                (string)($record['CType'] ?? ''),
                self::EXCLUDED_CONTENT_TYPES,
                true,
            ),
        ));
    }

    /**
     * Register cache dependencies for the selected
     * content records and their translation sources.
     */
    private function registerContentDependencies(
        CacheDataCollectorInterface $cacheCollector,
        array $contentRecords,
    ): void {
        $contentIds = [];

        foreach ($contentRecords as $record) {
            $contentIds[] = (int)($record['uid'] ?? 0);
            $contentIds[] = (int)($record['_LOCALIZED_UID'] ?? 0);
            $contentIds[] = (int)($record['l18n_parent'] ?? 0);
        }

        $this->pageContentCacheService->registerContentDependencies(
            $cacheCollector,
            $contentIds,
        );
    }

    /**
     * Mark a source page as active and limit
     * recursive and repeated rendering attempts.
     */
    private function enterSourcePage(int $sourcePageId): bool
    {
        if (isset($this->activeSourcePages[$sourcePageId])) {
            return false;
        }

        if ($this->renderingCount >= self::MAX_RENDERING_COUNT) {
            return false;
        }

        ++$this->renderingCount;

        $this->activeSourcePages[$sourcePageId] = true;

        return true;
    }

    /**
     * Release a source page after rendering.
     */
    private function leaveSourcePage(int $sourcePageId): void
    {
        unset($this->activeSourcePages[$sourcePageId]);
    }

    /**
     * Render the selected content records using
     * the native TYPO3 content rendering configuration.
     */
    private function renderContentRecords(
        array $contentRecords,
        ContentObjectRenderer $parentContentObjectRenderer,
        ServerRequestInterface $request,
    ): string {
        $content = '';

        foreach ($contentRecords as $record) {
            $contentObjectRenderer = GeneralUtility::makeInstance(
                ContentObjectRenderer::class,
            );

            $contentObjectRenderer->setParent(
                $parentContentObjectRenderer->data,
                $parentContentObjectRenderer->currentRecord,
            );

            $contentObjectRenderer->setRequest($request);

            $contentObjectRenderer->start(
                $record,
                'tt_content',
            );

            $contentObjectRenderer->lastChanged(
                (int)($record['tstamp'] ?? 0),
            );

            $content .= $contentObjectRenderer->cObjGetSingle(
                '<tt_content',
                [],
            );
        }

        return $content;
    }
}
