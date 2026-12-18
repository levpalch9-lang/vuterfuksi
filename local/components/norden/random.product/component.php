<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Loader;
$this->setFrameMode(true);
$arResult['ITEM'] = null;
if (Loader::includeModule('iblock')) {
    $iblock = CIBlock::GetList([],['TYPE'=>$arParams['IBLOCK_TYPE'] ?: 'norden','CODE'=>$arParams['IBLOCK_CODE'] ?: 'products','CHECK_PERMISSIONS'=>'N'])->Fetch();
    if ($iblock) {
        $res = CIBlockElement::GetList(['RAND'=>'ASC'],['IBLOCK_ID'=>(int)$iblock['ID'],'ACTIVE'=>'Y'],false,['nTopCount'=>1],['ID','IBLOCK_ID','NAME','CODE','PREVIEW_TEXT','PREVIEW_PICTURE','PROPERTY_PRICE','PROPERTY_IMAGE_URL','PROPERTY_SKU','PROPERTY_STOCK']);
        if ($row = $res->GetNext()) $arResult['ITEM'] = $row;
    }
}
$this->IncludeComponentTemplate();