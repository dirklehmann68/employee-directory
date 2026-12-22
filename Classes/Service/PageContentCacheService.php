<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\Service;

use TYPO3\CMS\Core\Cache\CacheDataCollectorInterface;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\EndTimeRestriction;
use TYPO3\CMS\Core\Database\Query\Restriction\HiddenRestriction;
use TYPO3\CMS\Core\Database\Query\Restriction\StartTimeRestriction;

final class PageContentCacheService
{
    public function __construct(
        private readonly ConnectionPool $connectionPool,
    ) {}

    /**
     * Register cache dependencies for the content source page
     * and its rootline.
     *
     * @param int[] $rootlinePageIds
     */
    public function registerPageDependencies(
        CacheDataCollectorInterface $cacheCollector,
        int $sourcePageId,
        array $rootlinePageIds = [],
    ): void {
        $pageIds = array_unique([
            $sourcePageId,
            ...$rootlinePageIds,
        ]);

        foreach ($pageIds as $pageId) {
            if ($pageId > 0) {
                $cacheCollector->addCacheTags(
                    new CacheTag('pageId_' . $pageId)
                );
            }
        }
    }

    /**
     * Register cache dependencies for selected content elements.
     *
     * @param int[] $contentIds
     */
    public function registerContentDependencies(
        CacheDataCollectorInterface $cacheCollector,
        array $contentIds,
    ): void {
        foreach (array_unique($contentIds) as $contentId) {
            if ($contentId > 0) {
                $cacheCollector->addCacheTags(
                    new CacheTag('tt_content_' . $contentId)
                );
            }
        }
    }

    /**
     * Find the next scheduled visibility transition of content
     * elements in the Normal column of the source page.
     */
    public function findNextContentTransition(
        int $sourcePageId,
        int $currentTimestamp,
    ): ?int {
        if ($sourcePageId <= 0) {
            return null;
        }

        $queryBuilder = $this->connectionPool
            ->getQueryBuilderForTable('tt_content');

        $queryBuilder->getRestrictions()
            ->removeByType(StartTimeRestriction::class)
            ->removeByType(EndTimeRestriction::class);

        foreach (['starttime', 'endtime'] as $field) {
            $quotedField = $queryBuilder->quoteIdentifier($field);
            $now = $queryBuilder->createNamedParameter(
                $currentTimestamp,
                Connection::PARAM_INT,
            );

            $queryBuilder->addSelectLiteral(
                'MIN(CASE WHEN ' . $quotedField . ' > ' . $now
                . ' THEN ' . $quotedField . ' ELSE NULL END) AS '
                . $quotedField
            );
        }

        $row = $queryBuilder
            ->from('tt_content')
            ->where(
                $queryBuilder->expr()->eq(
                    'pid',
                    $queryBuilder->createNamedParameter(
                        $sourcePageId,
                        Connection::PARAM_INT,
                    ),
                ),
                $queryBuilder->expr()->eq(
                    'colPos',
                    $queryBuilder->createNamedParameter(
                        0,
                        Connection::PARAM_INT,
                    ),
                ),
            )
            ->executeQuery()
            ->fetchAssociative();

        $next = null;

        foreach (['starttime', 'endtime'] as $field) {
            $value = $row[$field] ?? null;

            if ($value !== null && (int)$value > $currentTimestamp) {
                $transition = intdiv((int)$value + 59, 60) * 60;

                $next = min($next ?? PHP_INT_MAX, $transition);
            }
        }

        return $next;
    }

    /**
     * Find non-deleted page translations for cache dependencies
     * and scheduled visibility transitions.
     *
     * @param int[] $pageIds
     */
    public function findPageTranslationRecords(array $pageIds): array
    {
        $pageIds = array_values(array_unique(array_filter(
            array_map('intval', $pageIds),
            static fn (int $pageId): bool => $pageId > 0,
        )));

        if ($pageIds === []) {
            return [];
        }

        $queryBuilder = $this->connectionPool
            ->getQueryBuilderForTable('pages');

        $queryBuilder->getRestrictions()
            ->removeByType(HiddenRestriction::class)
            ->removeByType(StartTimeRestriction::class)
            ->removeByType(EndTimeRestriction::class);

        return $queryBuilder
            ->select(
                'uid',
                'l10n_parent',
                'sys_language_uid',
                'starttime',
                'endtime',
            )
            ->from('pages')
            ->where(
                $queryBuilder->expr()->in(
                    'l10n_parent',
                    $queryBuilder->createNamedParameter(
                        $pageIds,
                        Connection::PARAM_INT_ARRAY,
                    ),
                ),
                $queryBuilder->expr()->gt(
                    'sys_language_uid',
                    $queryBuilder->createNamedParameter(
                        0,
                        Connection::PARAM_INT,
                    ),
                ),
                $queryBuilder->expr()->eq(
                    't3ver_wsid',
                    $queryBuilder->createNamedParameter(
                        0,
                        Connection::PARAM_INT,
                    ),
                ),
            )
            ->executeQuery()
            ->fetchAllAssociative();
    }

    /**
     * Find the next scheduled visibility transition
     * of the source page or its rootline.
     *
     * @param array[] $pageRecords
     */
    public function findNextPageTransition(
        array $pageRecords,
        int $currentTimestamp,
    ): ?int {
        $next = null;

        foreach ($pageRecords as $pageRecord) {
            $startTime = (int)($pageRecord['starttime'] ?? 0);
            $endTime = (int)($pageRecord['endtime'] ?? 0);

            if ($startTime > 0) {
                $startTransition = intdiv($startTime + 59, 60) * 60;

                if ($startTransition > $currentTimestamp) {
                    $next = min($next ?? PHP_INT_MAX, $startTransition);
                }
            }

            if ($endTime > 0) {
                $sqlEndTransition = intdiv($endTime + 59, 60) * 60;
                $voterEndTransition = intdiv($endTime, 60) * 60 + 60;

                foreach ([$sqlEndTransition, $voterEndTransition] as $transition) {
                    if ($transition > $currentTimestamp) {
                        $next = min($next ?? PHP_INT_MAX, $transition);
                    }
                }
            }
        }

        return $next;
    }

    /**
     * Restrict the cache lifetime to the next scheduled
     * visibility transition of pages or content elements.
     *
     * @param array[] $pageRecords
     */
    public function restrictCacheLifetime(
        CacheDataCollectorInterface $cacheCollector,
        int $sourcePageId,
        array $pageRecords,
        int $currentTimestamp,
        int $executionTimestamp,
    ): void {
        $nextContentTransition = $this->findNextContentTransition(
            $sourcePageId,
            $currentTimestamp,
        );

        $nextPageTransition = $this->findNextPageTransition(
            $pageRecords,
            $currentTimestamp,
        );

        $nextTransition = min(
            $nextContentTransition ?? PHP_INT_MAX,
            $nextPageTransition ?? PHP_INT_MAX,
        );

        if ($nextTransition !== PHP_INT_MAX
            && $nextTransition > $currentTimestamp
        ) {
            $cacheCollector->restrictMaximumLifetime(
                max(1, $nextTransition - $executionTimestamp),
            );
        }
    }
}
