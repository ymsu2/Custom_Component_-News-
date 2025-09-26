<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

$this->addExternalCss($templateFolder . '/style.css');

if ($arResult['ERROR']): ?>
    <div class="custom-alert custom-alert-danger">
        <strong>Ошибка:</strong> <?= $arResult['ERROR'] ?>
    </div>
    <?php return;
endif; ?>

<div class="custom-iblock-list" data-component="custom:iblock.list">
    <?php if (empty($arResult['ITEMS'])): ?>
        <div class="custom-alert custom-alert-info">
            <?= GetMessage('CUSTOM_IBLOCK_NO_ELEMENTS') ?>
        </div>
    <?php else: ?>
        <!-- ЗАГОЛОВОК С ГРАДИЕНТОМ И ЗАКРУГЛЕННЫМИ УГЛАМИ -->
        <div class="custom-iblock-list__header-gradient">
            Кастомный компонент (Новости): <?= $arResult['COUNT'] ?>
        </div>
        
        <div class="custom-iblock-list__items">
            <?php foreach ($arResult['ITEMS'] as $index => $arItem): ?>
                <article class="custom-iblock-item" id="element-<?= $arItem['ID'] ?>">
                    <div class="custom-iblock-item__content">
                        <header class="custom-iblock-item__header">
                            <?php if (!empty($arItem['DISPLAY_DATE'])): ?>
                                <div class="custom-iblock-item__date">
                                    <?= $arItem['DISPLAY_DATE'] ?>
                                </div>
                            <?php endif; ?>
                            
                            <h2 class="custom-iblock-item__title">
                                <?= htmlspecialcharsbx($arItem['NAME']) ?>
                            </h2>
                        </header>
                        
                        <?php if (!empty($arItem['PREVIEW_TEXT'])): ?>
                            <div class="custom-iblock-item__description">
                                <?= $arItem['PREVIEW_TEXT'] ?>
                            </div>
                        <?php endif; ?>
                        
                        <footer class="custom-iblock-item__meta">
                            <div class="custom-iblock-item__section-info">
                                <span class="custom-iblock-item__section">
                                    <i class="custom-icon-section"></i>
                                    <strong>Раздел:</strong>
                                    <?= htmlspecialcharsbx($arItem['SECTION_NAME']) ?>
                                </span>
                            </div>
                        </footer>
                    </div>
                    
                    <?php if ($index < count($arResult['ITEMS']) - 1): ?>
                        <hr class="custom-iblock-item__separator">
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    BX.ready(function() {
        const component = document.querySelector('[data-component="custom:iblock.list"]');
        if (component) {
            console.log('Custom IBlock List component loaded successfully');
        }
    });
</script>