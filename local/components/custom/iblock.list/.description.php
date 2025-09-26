<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arComponentDescription = array(
    'NAME' => GetMessage('CUSTOM_IBLOCK_LIST_NAME'),
    'DESCRIPTION' => GetMessage('CUSTOM_IBLOCK_LIST_DESC'),
    'PATH' => array(
        'ID' => 'custom',
        'NAME' => GetMessage('CUSTOM_IBLOCK_LIST_PATH_NAME'),
    ),
    'ICON' => '/bitrix/images/custom.iblock.list/icon.gif',
);