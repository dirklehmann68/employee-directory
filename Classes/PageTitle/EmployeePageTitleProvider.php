<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\PageTitle;

use TYPO3\CMS\Core\PageTitle\AbstractPageTitleProvider;

final class EmployeePageTitleProvider extends AbstractPageTitleProvider
{
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
}
