<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>
<div class="catalog-component">
<?php if (!empty($arResult['VARIABLES']['ELEMENT_CODE'])): ?>
<?php $APPLICATION->IncludeComponent('bitrix:catalog.element','norden',['IBLOCK_TYPE'=>$arParams['IBLOCK_TYPE'],'IBLOCK_ID'=>$arParams['IBLOCK_ID'],'ELEMENT_CODE'=>$arResult['VARIABLES']['ELEMENT_CODE'],'PROPERTY_CODE'=>$arParams['DETAIL_PROPERTY_CODE'],'SET_TITLE'=>'Y','ADD_ELEMENT_CHAIN'=>'Y','CACHE_TYPE'=>'A','CACHE_TIME'=>'3600'],$component); ?>
<?php else: ?>
<?php $APPLICATION->IncludeComponent('bitrix:catalog.section','norden',['IBLOCK_TYPE'=>$arParams['IBLOCK_TYPE'],'IBLOCK_ID'=>$arParams['IBLOCK_ID'],'SECTION_ID'=>$arResult['VARIABLES']['SECTION_ID'] ?? 0,'SECTION_CODE'=>$arResult['VARIABLES']['SECTION_CODE'] ?? '','INCLUDE_SUBSECTIONS'=>'Y','SHOW_ALL_WO_SECTION'=>'Y','PAGE_ELEMENT_COUNT'=>$arParams['PAGE_ELEMENT_COUNT'],'PROPERTY_CODE'=>$arParams['LIST_PROPERTY_CODE'],'ELEMENT_SORT_FIELD'=>'SORT','ELEMENT_SORT_ORDER'=>'ASC','CACHE_TYPE'=>'A','CACHE_TIME'=>'3600','DISPLAY_BOTTOM_PAGER'=>'Y','PAGER_TEMPLATE'=>''],$component); ?>
<?php endif; ?>
</div>