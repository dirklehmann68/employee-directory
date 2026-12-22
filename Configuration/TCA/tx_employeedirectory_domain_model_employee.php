<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.record',
        'label' => 'last_name',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'translationSource' => 'l10n_source',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'prependAtCopy' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:common.copy',
        'hideAtCopy' => true,
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
            'fe_group' => 'fe_group',
        ],
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'types' => [
        '1' => [
            'showitem' => '
                image, title, first_name, last_name, slug,
                phone, email, room, location, office_hours,
                department, job_function,
                --div--;LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:tabs.detail,
                use_page_content, content_page, content_fallback,
                description, detail_page,
                --div--;core.form.tabs:language,
                sys_language_uid, l10n_parent,
                --div--;LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:tabs.access,
                hidden, --palette--;;access
            ',
        ],
    ],
    'palettes' => [
        'access' => [
            'label' => 'core.form.palettes:access',
            'showitem' => '
                starttime, endtime,
                --linebreak--, fe_group
            ',
        ],
    ],
    'columns' => [
        'hidden' => [
            'label' => 'core.db.general:enabled',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        'label' => '',
                        'value' => '',
                        'invertStateDisplay' => true,
                    ],
                ],
            ],
        ],
        'starttime' => [
            'label' => 'core.db.general:starttime',
            'config' => [
                'type' => 'datetime',
                'default' => 0,
            ],
        ],
        'endtime' => [
            'label' => 'core.db.general:endtime',
            'config' => [
                'type' => 'datetime',
                'default' => 0,
            ],
        ],
        'fe_group' => [
            'label' => 'core.db.general:fe_group',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'fe_groups',
                'size' => 5,
                'autoSizeMax' => 20,
                'minitems' => 0,
                'maxitems' => 100,
                'items' => [
                    [
                        'label' => 'core.db.general:fe_group.hide_at_login',
                        'value' => -1,
                    ],
                    [
                        'label' => 'core.db.general:fe_group.any_login',
                        'value' => -2,
                    ],
                    [
                        'label' => 'core.db.general:fe_group.usergroups',
                        'value' => '--div--',
                    ],
                ],
            ],
        ],
        'image' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.image',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 1,
            ],
        ],
        'title' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.title',
            'config' => [
                'type' => 'input',
                'max' => 50,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
        'first_name' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.first_name',
            'config' => [
                'type' => 'input',
                'max' => 255,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
        'last_name' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.last_name',
            'config' => [
                'type' => 'input',
                'max' => 255,
                'required' => true,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
        'slug' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.slug',
            'config' => [
                'type' => 'slug',
                'required' => true,
                'size' => 50,
                'generatorOptions' => [
                    'fields' => ['title', 'first_name', 'last_name'],
                    'fieldSeparator' => '-',
                    'prefixParentPageSlug' => false,
                ],
                'fallbackCharacter' => '-',
                'eval' => 'uniqueInSite',
                'default' => '',
            ],
        ],
        'phone' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.phone',
            'l10n_mode' => 'exclude',
            'config' => [
                'type' => 'input',
                'max' => 50,
            ],
        ],
        'email' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.email',
            'l10n_mode' => 'exclude',
            'config' => [
                'type' => 'email',
            ],
        ],
        'room' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.room',
            'l10n_mode' => 'exclude',
            'config' => [
                'type' => 'input',
                'max' => 50,
            ],
        ],
        'location' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.location',
            'config' => [
                'type' => 'input',
                'max' => 50,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
        'office_hours' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.office_hours',
            'config' => [
                'type' => 'text',
                'rows' => 3,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
        'description' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.description',
            'displayCond' => [
                'OR' => [
                    'FIELD:use_page_content:=:0',
                    'FIELD:content_fallback:=:1',
                ],
            ],
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
            ],
        ],
        'detail_page' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.detail_page',
            'description' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.detail_page.description',
            'config' => [
                'type' => 'link',
                'allowedTypes' => ['page'],
                'appearance' => [
                    'enableBrowser' => true,
                ],
            ],
        ],
        'use_page_content' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.use_page_content',
            'description' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.use_page_content.description',
            'onChange' => 'reload',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
        'content_page' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.content_page',
            'description' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.content_page.description',
            'displayCond' => 'FIELD:use_page_content:=:1',
            'config' => [
                'type' => 'group',
                'allowed' => 'pages',
                'size' => 1,
                'relationship' => 'manyToOne',
                'minitems' => 0,
                'maxitems' => 1,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
        'content_fallback' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.content_fallback',
            'description' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.content_fallback.description',
            'displayCond' => 'FIELD:use_page_content:=:1',
            'onChange' => 'reload',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
        'department' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.department',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_employeedirectory_domain_model_department',
                'foreign_table_where' => 'AND {#tx_employeedirectory_domain_model_department}.{#sys_language_uid} IN (0, -1)',
                'items' => [
                    [
                        'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.department.none',
                        'value' => 0,
                    ],
                ],
            ],
        ],
        'job_function' => [
            'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.job_function',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_employeedirectory_domain_model_jobfunction',
                'foreign_table_where' => 'AND {#tx_employeedirectory_domain_model_jobfunction}.{#sys_language_uid} IN (0, -1)',
                'items' => [
                    [
                        'label' => 'LLL:EXT:employee_directory/Resources/Private/Language/locallang_db.xlf:employee.job_function.none',
                        'value' => 0,
                    ],
                ],
            ],
        ],
    ],
];