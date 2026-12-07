<?php

declare(strict_types=1);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns('tt_content', [
    'json' => [
        'label' => 'Example JSON',
        'description' => 'This editor has some nice features like syntax highlighting, validation and more.',
        'config' => [
            'type' => 'user',
            'renderType' => 'jsonEditor',
        ],
    ],
    'json_tree' => [
        'label' => 'Example JSON in tree mode',
        'config' => [
            'type' => 'user',
            'renderType' => 'jsonEditor',
            'options' => [
                'mode' => 'tree',
            ],
        ],
    ],
    'json_children' => [
        'label' => 'Inline records with JSON',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tt_content',
            'foreign_field' => 'json_parent',
            'overrideChildTca' => [
                'columns' => [
                    'CType' => [
                        'config' => [
                            'default' => 'textmedia',
                        ],
                    ],
                ],
                'types' => [
                    'textmedia' => [
                        'showitem' => 'CType,header,json',
                    ],
                ],
            ],
        ],
    ],
    'json_parent' => [
        'config' => [
            'type' => 'passthrough',
        ],
    ],
]);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    'json,json_tree',
    'textmedia',
    'after:bodytext'
);

// The inline parent must not render a JSON editor itself, so the child editors are only loaded via AJAX
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    'json_children',
    'text',
    'after:bodytext'
);
