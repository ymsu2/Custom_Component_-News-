<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle("Кастомный компонент");

$APPLICATION->IncludeComponent(
    'custom:iblock.list',
    '.default',
    array(
        'IBLOCK_ID' => 12, // Здесь нужно указать реальный ID инфоблока, который существует в системе
        'ELEMENT_COUNT' => 5,
        'SORT_BY' => 'ID',
        'SORT_ORDER' => 'DESC',
        'CACHE_TIME' => 3600,
        'CACHE_TYPE' => 'A'
    ),
    false
);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>