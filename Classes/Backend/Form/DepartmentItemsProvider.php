<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\Backend\Form;

use TYPO3\CMS\Core\DataHandling\ItemsProcessorContext;
use TYPO3\CMS\Core\DataHandling\ItemsProcessorInterface;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Schema\Struct\SelectItemCollection;
use TYPO3\CMS\Core\Schema\Struct\SelectItem;
use TYPO3\CMS\Core\Site\SiteFinder;
use DirkLehmann\EmployeeDirectory\Service\AlphabetService;

final class DepartmentItemsProvider implements ItemsProcessorInterface
{
    public function __construct(
        private readonly ConnectionPool $connectionPool,
        private readonly SiteFinder $siteFinder,
        private readonly AlphabetService $alphabetService
    ) {
    }

    public function processItems(
        SelectItemCollection $items,
        ItemsProcessorContext $context,
    ): SelectItemCollection {
        $parentRow = $context->additionalParameters['flexParentDatabaseRow'] ?? [];
        // Determine the language of the plugin content element.
        $languageId = $parentRow['sys_language_uid'] ?? 0;

        if (is_array($languageId)) {
            $languageId = reset($languageId);
        }

        $languageId = max(0, (int)$languageId);
        // Resolve the locale from the TYPO3 site configuration.
        $locale = 'root';
        $pageId = (int)($parentRow['pid'] ?? 0);

        if ($pageId > 0) {
            try {
                $site = $this->siteFinder->getSiteByPageId($pageId);
                $locale = $site
                    ->getLanguageById($languageId)
                    ->getLocale()
                    ->getName();
            } catch (
                \TYPO3\CMS\Core\Exception\SiteNotFoundException |
                \InvalidArgumentException $exception
            ) {
                // Use neutral Unicode collation as fallback.
            }
        }

        $startingPoints = $parentRow['pages'] ?? '';

        if (is_array($startingPoints)) {
            $startingPoints = implode(',', $startingPoints);
        }

        $startingPoints = (string)$startingPoints;

        $pageIds = array_values(array_unique(array_filter(
            array_map('intval', explode(',', $startingPoints)),
            static fn (int $pageId): bool => $pageId > 0
        )));

        if ($pageIds === []) {
            return $items;
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(
            'tx_employeedirectory_domain_model_department'
        );

        $departments = $queryBuilder
            ->select('uid', 'title', 'sys_language_uid', 'l10n_parent')
            ->from('tx_employeedirectory_domain_model_department')
            ->where(
                $queryBuilder->expr()->in(
                    'pid',
                    $queryBuilder->createNamedParameter(
                        $pageIds,
                        \Doctrine\DBAL\ArrayParameterType::INTEGER
                    )
                )
            )
            ->andWhere(
                $queryBuilder->expr()->eq(
                    'hidden',
                    $queryBuilder->createNamedParameter(0, \Doctrine\DBAL\ParameterType::INTEGER)
                )
            )
            ->orderBy('title', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();

        // Collect original and language-independent departments.
        $originalDepartments = [];

        foreach ($departments as $department) {
            if ((int)$department['sys_language_uid'] <= 0) {
                $originalDepartments[(int)$department['uid']] = $department;
            }
        }

        // Replace labels with translations matching the plugin language.
        if ($languageId > 0) {
            foreach ($departments as $department) {
                $parentUid = (int)$department['l10n_parent'];

                if (
                    (int)$department['sys_language_uid'] === $languageId
                    && isset($originalDepartments[$parentUid])
                ) {
                    $originalDepartments[$parentUid]['title'] =
                        $department['title'];
                }
            }
        }

        // Sort the resulting department labels by language.
        $collator = $this->alphabetService->createCollator($locale);

        uasort(
            $originalDepartments,
            static fn (array $a, array $b): int =>
                $collator->compare(
                    (string)$a['title'],
                    (string)$b['title']
                ) ?: 0
        );

        // Always use the original department UID as the selection value.
        foreach ($originalDepartments as $uid => $department) {
            $items->add(
                new SelectItem(
                    type: 'select',
                    label: (string)$department['title'],
                    value: (int)$uid
                )
            );
        }

        return $items;
    }
}