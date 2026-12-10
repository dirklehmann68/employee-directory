<?php

declare(strict_types=1);

namespace DirkLehmann\EmployeeDirectory\Service;

use DirkLehmann\EmployeeDirectory\Domain\Model\Employee;

class AlphabetService
{
    /**
     * Liefert das Alphabet für die angegebene Sprache.
     */
    public function getAlphabet(string $locale): array
    {
        $language = strtolower(
            explode('_', str_replace('-', '_', $locale))[0]
        );

        return match ($language) {
            'sv' => $this->splitAlphabet(
                'ABCDEFGHIJKLMNOPQRSTUVWXYZÅÄÖ'
            ),

            'da' => $this->splitAlphabet(
                'ABCDEFGHIJKLMNOPQRSTUVWXYZÆØÅ'
            ),

            'pl' => $this->splitAlphabet(
                'AĄBCĆDEĘFGHIJKLŁMNŃOÓPRSŚTUWYZŹŻ'
            ),

            'cs' => [
                'A', 'Á', 'B', 'C', 'Č', 'D', 'Ď',
                'E', 'É', 'Ě', 'F', 'G', 'H', 'CH',
                'I', 'Í', 'J', 'K', 'L', 'M', 'N', 'Ň',
                'O', 'Ó', 'P', 'Q', 'R', 'Ř', 'S', 'Š',
                'T', 'Ť', 'U', 'Ú', 'Ů', 'V', 'W',
                'X', 'Y', 'Ý', 'Z', 'Ž',
            ],

            'es' => $this->splitAlphabet(
                'ABCDEFGHIJKLMNÑOPQRSTUVWXYZ'
            ),

            'ru' => $this->splitAlphabet(
                'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ'
            ),

            default => range('A', 'Z'),
        };
    }

    /**
     * Ergänzt das sprachtypische Alphabet um tatsächlich
     * vorhandene alphabetfremde Anfangsbuchstaben.
     */
    public function extendAlphabet(
        array $alphabet,
        array $availableInitials,
        string $locale
    ): array {
        $additionalLetters = array_values(
            array_diff(
                array_keys($availableInitials),
                $alphabet
            )
        );

        if ($additionalLetters === []) {
            return $alphabet;
        }

        $collator = new \Collator($locale);
        $collator->sort($additionalLetters);

        return array_merge(
            $alphabet,
            $additionalLetters
        );
    }

    /**
     * Ermittelt den sprachgerechten Anfangsbuchstaben eines Nachnamens.
     */
    public function getInitial(string $lastName, string $locale): string
    {
        $lastName = mb_strtoupper(trim($lastName), 'UTF-8');

        if ($lastName === '') {
            return '';
        }

        $lastName = \Normalizer::normalize(
            $lastName,
            \Normalizer::FORM_C
        ) ?: $lastName;

        $language = strtolower(
            explode('_', str_replace('-', '_', $locale))[0]
        );

        $alphabet = $this->getAlphabet($locale);

        // Tschechisches CH als eigenständiger Buchstabe.
        if ($language === 'cs' && str_starts_with($lastName, 'CH')) {
            return 'CH';
        }

        $initial = mb_substr($lastName, 0, 1, 'UTF-8');

        // Eigenständige Buchstaben des jeweiligen Alphabets erhalten.
        if (in_array($initial, $alphabet, true)) {
            return $initial;
        }

        // Sonderbuchstaben ohne einfache Unicode-Zerlegung.
        $initial = strtr($initial, [
            'Æ' => 'A',
            'Œ' => 'O',
            'Ø' => 'O',
            'Ł' => 'L',
            'Đ' => 'D',
            'Ð' => 'D',
            'Þ' => 'T',
            'ẞ' => 'S',
        ]);

        // Diakritische Zeichen entfernen.
        $normalized = \Normalizer::normalize(
            $initial,
            \Normalizer::FORM_D
        );

        if ($normalized !== false) {
            $initial = preg_replace('/\p{M}+/u', '', $normalized)
                ?? $initial;
        }

        return $initial;
    }

    /**
     * Erstellt einen sprachabhängigen Collator
     * mit natürlicher Zahlensortierung.
     */
    public function createCollator(string $locale): \Collator
    {
        $collator = new \Collator($locale);
        $collator->setStrength(\Collator::SECONDARY);
        $collator->setAttribute(
            \Collator::NUMERIC_COLLATION,
            \Collator::ON
        );

        return $collator;
    }

    /**
     * Sortiert Mitarbeiter sprachabhängig nach Nachname und Vorname.
     *
     * @param Employee[] $employees
     * @return Employee[]
     */
    public function sortEmployees(array $employees, string $locale): array
    {
        $collator = new \Collator($locale);

        $collator->setStrength(\Collator::SECONDARY);

        usort(
            $employees,
            static function (Employee $a, Employee $b) use ($collator): int {
                $result = $collator->compare(
                    $a->getLastName(),
                    $b->getLastName()
                );

                if ($result !== false && $result !== 0) {
                    return $result;
                }

                $result = $collator->compare(
                    $a->getFirstName(),
                    $b->getFirstName()
                );

                if ($result !== false && $result !== 0) {
                    return $result;
                }

                return $a->getUid() <=> $b->getUid();
            }
        );

        return $employees;
    }

    /**
     * Prüft einen Nachnamen anhand fehlertoleranter Suchvarianten.
     */
    public function matchesName(string $lastName, string $search): bool
    {
        $search = trim($search);

        if ($search === '') {
            return true;
        }

        foreach ([false, true] as $expanded) {
            $normalizedName = $this->normalizeForSearch(
                $lastName,
                $expanded
            );

            $normalizedSearch = $this->normalizeForSearch(
                $search,
                $expanded
            );

            if (
                $normalizedSearch !== ''
                && str_contains($normalizedName, $normalizedSearch)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Normalisiert einen Namen für die fehlertolerante Suche.
     */
    private function normalizeForSearch(
        string $value,
        bool $expanded = false
    ): string {
        $value = mb_strtoupper(trim($value), 'UTF-8');

        $value = \Normalizer::normalize(
            $value,
            \Normalizer::FORM_C
        ) ?: $value;

        $value = strtr($value, [
            'Ä' => $expanded ? 'AE' : 'A',
            'Ö' => $expanded ? 'OE' : 'O',
            'Ü' => $expanded ? 'UE' : 'U',
            'Å' => $expanded ? 'AA' : 'A',
            'Ø' => $expanded ? 'OE' : 'O',
            'Æ' => 'AE',
            'Œ' => 'OE',
            'Ł' => 'L',
            'Đ' => 'D',
            'Ð' => 'D',
            'Þ' => 'TH',
            'ẞ' => 'SS',
            'ß' => 'SS',
        ]);

        $normalized = \Normalizer::normalize(
            $value,
            \Normalizer::FORM_D
        );

        if ($normalized !== false) {
            $value = preg_replace('/\p{M}+/u', '', $normalized)
                ?? $value;
        }

        return $value;
    }

    /**
     * Zerlegt ein Unicode-Alphabet in einzelne Buchstaben.
     */
    private function splitAlphabet(string $alphabet): array
    {
        return mb_str_split($alphabet, 1, 'UTF-8');
    }
}