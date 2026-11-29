<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:department.record',
        'label' => 'title',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'translationSource' => 'l10n_source',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'hideAtCopy' => true,
        'prependAtCopy' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:common.copy',
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'types' => [
        '1' => [
            'showitem' => '
                title, description, description_display, detail_link,
                --div--;core.form.tabs:language,
                sys_language_uid, l10n_parent,
                --div--;LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:tabs.access,
                hidden
            ',
        ],
    ],
    'columns' => [
        'hidden' => [
            'label' => 'core.db.general:enabled',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
                'items' => [
                    [
                        'label' => '',
                        'value' => '',
                        'invertStateDisplay' => true,
                    ],
                ],
            ],
        ],
        'title' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:department.title',
            'config' => [
                'type' => 'input',
                'max' => 255,
                'required' => true,
            ],
        ],
        'description' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:department.description',
            'description' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:department.description.help',
            'config' => [
                'type' => 'text',
                'rows' => 4,
            ],
        ],
        'description_display' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:department.description_display',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:department.description_display.subline',
                        'value' => 'subline',
                    ],
                    [
                        'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:department.description_display.text',
                        'value' => 'text',
                    ],
                ],
                'default' => 'subline',
            ],
        ],
        'detail_link' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:department.detail_link',
            'description' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:department.detail_link.help',
            'config' => [
                'type' => 'link',
                'allowedTypes' => ['page'],
            ],
        ],
    ],
];