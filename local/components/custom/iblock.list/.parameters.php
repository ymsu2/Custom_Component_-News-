<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arComponentParameters = [
    'PARAMETERS' => [
        'IBLOCK_ID' => [
            'PARENT' => 'BASE',
            'NAME' => GetMessage('CUSTOM_IBLOCK_ID'),
            'TYPE' => 'STRING',
            'DEFAULT' => '',
        ],
        'ELEMENT_COUNT' => [
            'PARENT' => 'BASE',
            'NAME' => GetMessage('CUSTOM_ELEMENT_COUNT'),
            'TYPE' => 'STRING',
            'DEFAULT' => '10',
        ],
        'SORT_BY' => [
            'PARENT' => 'BASE',
            'NAME' => GetMessage('CUSTOM_SORT_BY'),
            'TYPE' => 'LIST',
            'VALUES' => [
                'ID' => 'ID',
                'NAME' => 'NAME',
                'SORT' => 'SORT',
                'ACTIVE_FROM' => 'ACTIVE_FROM',
            ],
            'DEFAULT' => 'SORT',
        ],
        'SORT_ORDER' => [
            'PARENT' => 'BASE',
            'NAME' => GetMessage('CUSTOM_SORT_ORDER'),
            'TYPE' => 'LIST',
            'VALUES' => [
                'ASC' => GetMessage('CUSTOM_SORT_ASC'),
                'DESC' => GetMessage('CUSTOM_SORT_DESC'),
            ],
            'DEFAULT' => 'ASC',
        ],
        'CACHE_TIME' => [
            'DEFAULT' => 3600,
        ],
    ],
];