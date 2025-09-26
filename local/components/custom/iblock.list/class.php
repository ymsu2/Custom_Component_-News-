<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Iblock\IblockTable;
use Bitrix\Iblock\SectionTable;

class CustomIblockListComponent extends CBitrixComponent implements Controllerable
{
    public function onPrepareComponentParams($arParams)
    {
        $arParams['IBLOCK_ID'] = (int)$arParams['IBLOCK_ID'];
        $arParams['ELEMENT_COUNT'] = (int)($arParams['ELEMENT_COUNT'] ?? 10);
        $arParams['CACHE_TIME'] = (int)($arParams['CACHE_TIME'] ?? 3600);
        $arParams['SORT_BY'] = $arParams['SORT_BY'] ?? 'SORT';
        $arParams['SORT_ORDER'] = $arParams['SORT_ORDER'] ?? 'ASC';
        
        return $arParams;
    }

    public function executeComponent()
    {
        try {
            if (!$this->checkModules()) {
                return;
            }

            if ($this->startResultCache()) {
                $this->getElements();
                $this->includeComponentTemplate();
            }
        } catch (Exception $e) {
            $this->abortResultCache();
            ShowError($e->getMessage());
        }
    }

    private function checkModules()
    {
        if (!Loader::includeModule('iblock')) {
            $this->arResult['ERROR'] = GetMessage('CUSTOM_IBLOCK_MODULE_NOT_INSTALLED');
            return false;
        }
        return true;
    }

    private function getElements()
    {
        // Проверяем, что инфоблок существует
        if ($this->arParams['IBLOCK_ID'] <= 0) {
            $this->arResult['ERROR'] = 'Не указан ID инфоблока';
            return;
        }

        // Получаем информацию об инфоблоке
        $iblock = IblockTable::getList([
            'filter' => ['=ID' => $this->arParams['IBLOCK_ID']],
            'select' => ['ID', 'NAME']
        ])->fetch();

        if (!$iblock) {
            $this->arResult['ERROR'] = 'Инфоблок с ID ' . $this->arParams['IBLOCK_ID'] . ' не найден';
            return;
        }

        // Используем более надежный подход для получения элементов и разделов
        $arFilter = [
            'IBLOCK_ID' => $this->arParams['IBLOCK_ID'],
            'ACTIVE' => 'Y',
            'CHECK_PERMISSIONS' => 'Y'
        ];

        $arSelect = [
            'ID',
            'NAME',
            'PREVIEW_TEXT',
            'IBLOCK_SECTION_ID',
            'DATE_ACTIVE_FROM',
            'IBLOCK_SECTION_ID'
        ];

        // Получаем элементы с информацией о разделах
        $dbElements = \CIBlockElement::GetList(
            [$this->arParams['SORT_BY'] => $this->arParams['SORT_ORDER']],
            $arFilter,
            false,
            ['nTopCount' => $this->arParams['ELEMENT_COUNT']],
            $arSelect
        );

        $arElements = [];
        $sectionIds = [];

        while ($arElement = $dbElements->GetNext()) {
            // Сохраняем ID раздела
            if ($arElement['IBLOCK_SECTION_ID'] > 0) {
                $sectionIds[] = $arElement['IBLOCK_SECTION_ID'];
            }
            
            // Форматируем дату
            if ($arElement['DATE_ACTIVE_FROM']) {
                $arElement['DISPLAY_DATE'] = FormatDate('d.m.Y', MakeTimeStamp($arElement['DATE_ACTIVE_FROM']));
            }
            
            $arElements[] = $arElement;
        }

        // Получаем названия разделов
        $arSections = $this->getSections($sectionIds);

        // Добавляем названия разделов к элементам
        foreach ($arElements as &$arElement) {
            $sectionId = $arElement['IBLOCK_SECTION_ID'];
            if ($sectionId > 0 && isset($arSections[$sectionId])) {
                $arElement['SECTION_NAME'] = $arSections[$sectionId];
            } else {
                // Если раздел не найден, используем название инфоблока как раздел по умолчанию
                $arElement['SECTION_NAME'] = $iblock['NAME'];
            }
        }

        $this->arResult['ITEMS'] = $arElements;
        $this->arResult['COUNT'] = count($arElements);
        $this->arResult['IBLOCK_NAME'] = $iblock['NAME'];
    }

    private function getSections($sectionIds)
    {
        if (empty($sectionIds)) {
            return [];
        }

        $arSections = [];
        
        // Используем D7 для получения разделов
        $sections = SectionTable::getList([
            'filter' => ['=ID' => $sectionIds],
            'select' => ['ID', 'NAME']
        ]);

        while ($section = $sections->fetch()) {
            $arSections[$section['ID']] = $section['NAME'];
        }

        return $arSections;
    }

    // Методы для AJAX
    public function configureActions()
    {
        return [
            'getElements' => [
                'prefilters' => [],
            ],
        ];
    }

    public function getElementsAction($iblockId, $count = 10)
    {
        if (!Loader::includeModule('iblock')) {
            return ['ERROR' => GetMessage('CUSTOM_IBLOCK_MODULE_NOT_INSTALLED')];
        }

        $this->arParams['IBLOCK_ID'] = (int)$iblockId;
        $this->arParams['ELEMENT_COUNT'] = (int)$count;

        $this->getElements();

        return $this->arResult;
    }
}