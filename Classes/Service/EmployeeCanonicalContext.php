<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\Service;

use TYPO3\CMS\Core\Routing\PageArguments;

final class EmployeeCanonicalContext
{
    private ?PageArguments $routing = null;

    private ?int $employeeUid = null;

    private ?string $pluginName = null;

    private bool $ambiguous = false;

    public function setProfile(
        PageArguments $routing,
        int $employeeUid,
        string $pluginName
    ): void {
        if ($this->routing !== $routing) {
            $this->reset();
            $this->routing = $routing;
        }

        if ($this->ambiguous) {
            return;
        }

        if (
            $employeeUid <= 0
            || !in_array($pluginName, ['EmployeeList', 'EmployeeDetail'], true)
        ) {
            $this->ambiguous = true;
            return;
        }

        if (
            $this->employeeUid !== null
            && (
                $this->employeeUid !== $employeeUid
                || $this->pluginName !== $pluginName
            )
        ) {
            $this->ambiguous = true;
            return;
        }

        $this->employeeUid = $employeeUid;
        $this->pluginName = $pluginName;
    }

    public function getEmployeeUid(PageArguments $routing): ?int
    {
        return $this->routing === $routing && !$this->ambiguous
            ? $this->employeeUid
            : null;
    }

    public function getPluginName(PageArguments $routing): ?string
    {
        return $this->routing === $routing && !$this->ambiguous
            ? $this->pluginName
            : null;
    }

    public function reset(): void
    {
        $this->routing = null;
        $this->employeeUid = null;
        $this->pluginName = null;
        $this->ambiguous = false;
    }
}
