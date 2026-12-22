<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\Service;

use TYPO3\CMS\Core\Context\LanguageAspect;
use TYPO3\CMS\Core\Context\LanguageAspectFactory;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Schema\LanguageMarker;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Type\Bitmask\PageTranslationVisibility;
use TYPO3\CMS\Core\Utility\MathUtility;

final class PageContentLanguageService
{
    public function __construct(
        private readonly PageRepository $pageRepository,
    ) {}

    /**
     * Resolve the language aspect for the selected source page.
     *
     * Returns null if the source page is not available
     * in the requested language or its fallback languages.
     */
    public function resolve(
        array $pageRecord,
        SiteLanguage $siteLanguage
    ): ?LanguageAspect {
        if ($pageRecord === []) {
            return null;
        }

        $languageAspect = LanguageAspectFactory::createFromSiteLanguage(
            $siteLanguage
        );

        $languageId = $languageAspect->getId();
        $contentId = $languageAspect->getContentId();

        $pageTranslationVisibility = new PageTranslationVisibility(
            (int)($pageRecord['l18n_cfg'] ?? 0)
        );

        if ($languageId > LanguageMarker::DEFAULT_LANGUAGE) {
            $pageRecord = $this->pageRepository->getPageOverlay(
                $pageRecord,
                $languageAspect
            );

            if ($pageRecord === []) {
                return null;
            }

            $overlaidLanguageId = (int)(
                $pageRecord['sys_language_uid']
                ?? LanguageMarker::DEFAULT_LANGUAGE
            );

            if ($overlaidLanguageId !== $languageId) {
                if ($pageTranslationVisibility->shouldHideTranslationIfNoTranslatedRecordExists()) {
                    return null;
                }

                switch ($languageAspect->getLegacyLanguageMode()) {
                    case 'strict':
                        return null;

                    case 'content_fallback':
                        $fallbackFound = false;

                        foreach ($languageAspect->getFallbackChain() as $fallback) {
                            if ($fallback === 'pageNotFound') {
                                return null;
                            }

                            if (
                                $fallback === 0
                                || $fallback === '0'
                                || $fallback === ''
                            ) {
                                $contentId = LanguageMarker::DEFAULT_LANGUAGE;
                                $fallbackFound = true;
                                break;
                            }

                            if (
                                MathUtility::canBeInterpretedAsInteger($fallback)
                                && $overlaidLanguageId === (int)$fallback
                            ) {
                                $contentId = (int)$fallback;
                                $fallbackFound = true;
                                break;
                            }
                        }

                        if (!$fallbackFound) {
                            return null;
                        }

                        break;

                    default:
                        $languageId = LanguageMarker::DEFAULT_LANGUAGE;
                        $contentId = LanguageMarker::DEFAULT_LANGUAGE;
                }
            }
        }

        $resolvedLanguageAspect = new LanguageAspect(
            $languageId,
            $contentId,
            $languageAspect->getOverlayType(),
            $languageAspect->getFallbackChain()
        );

        if (
            (!$resolvedLanguageAspect->getContentId()
                || !$resolvedLanguageAspect->getId())
            && $pageTranslationVisibility->shouldBeHiddenInDefaultLanguage()
        ) {
            return null;
        }

        return $resolvedLanguageAspect;
    }
}