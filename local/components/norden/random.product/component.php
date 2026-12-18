<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;

$this->setFrameMode(true);
$arResult['ITEM'] = null;

if (!Loader::includeModule('iblock')) {
    return;
}

$cacheTime = max(0, (int)($arParams['CACHE_TIME'] ?? 3600));
if (($arParams['CACHE_TYPE'] ?? 'A') === 'N') $cacheTime = 0;
if (!$this->startResultCache($cacheTime, [$arParams['IBLOCK_TYPE'] ?? 'norden', $arParams['IBLOCK_CODE'] ?? 'products'])) {
    return;
}

$iblock = CIBlock::GetList([], [
    'TYPE' => $arParams['IBLOCK_TYPE'] ?: 'norden',
    'CODE' => $arParams['IBLOCK_CODE'] ?: 'products',
    'CHECK_PERMISSIONS' => 'N',
])->Fetch();

if ($iblock) {
    $query = CIBlockElement::GetList(
        ['RAND' => 'ASC'],
        ['IBLOCK_ID' => (int)$iblock['ID'], 'ACTIVE' => 'Y'],
        false,
        ['nTopCount' => 1],
        ['ID','IBLOCK_ID','NAME','CODE','DETAIL_PAGE_URL','PREVIEW_TEXT','PREVIEW_PICTURE','PROPERTY_PRICE','PROPERTY_PHOTO','PROPERTY_IMAGE_URL','PROPERTY_SKU','PROPERTY_STOCK']
    );
    if ($row = $query->GetNext()) {
        $arResult['ITEM'] = $row;
    }
}

$this->IncludeComponentTemplate();
