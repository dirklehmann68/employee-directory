<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\EventListener;

use Psr\EventDispatcher\EventDispatcherInterface;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\Cache\Event\AddCacheTagEvent;
use TYPO3\CMS\Core\Domain\Event\AfterRecordLanguageOverlayEvent;

final readonly class AddLocalizedEmployeeCacheTag
{
    private const TABLE = 'tx_employeedirectory_domain_model_employee';

    public function __construct(
        private EventDispatcherInterface $eventDispatcher,
    ) {}

    #[AsEventListener]
    public function __invoke(AfterRecordLanguageOverlayEvent $event): void
    {
        if ($event->getTable() !== self::TABLE) {
            return;
        }

        $record = $event->getLocalizedRecord();
        $localizedUid = (int)($record['_LOCALIZED_UID'] ?? 0);

        if ($localizedUid <= 0 || $localizedUid === (int)($record['uid'] ?? 0)) {
            return;
        }

        $this->eventDispatcher->dispatch(
            new AddCacheTagEvent(
                new CacheTag(
                    name: self::TABLE . '_' . $localizedUid
                ),
            ),
        );
    }
}
