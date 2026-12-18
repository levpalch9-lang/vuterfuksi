<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Каталог снаряжения');
CModule::IncludeModule('iblock');
$block = CIBlock::GetList([], ['TYPE'=>'norden','CODE'=>'products','CHECK_PERMISSIONS'=>'N'])->Fetch();
?>
<main class="page-main">
  <section class="page-hero page-hero--catalog"><div class="container"><p class="eyebrow eyebrow--light">NORDEN EQUIPMENT</p><h1>Всё для <em>большого пути.</em></h1><p>Надёжное снаряжение для тех, кто выбирает свободу движения.</p></div></section>
  <div class="container section">
    <div class="breadcrumbs"><a href="/">Главная</a><span>/</span><b>Каталог</b></div>
    <?php if ($block): ?>
      <?php $APPLICATION->IncludeComponent('bitrix:catalog','.default',['IBLOCK_TYPE'=>'norden','IBLOCK_ID'=>(int)$block['ID'],'TEMPLATE_THEME'=>'','HIDE_NOT_AVAILABLE'=>'N','BASKET_URL'=>'/personal/','ACTION_VARIABLE'=>'action','PRODUCT_ID_VARIABLE'=>'id','SECTION_ID_VARIABLE'=>'SECTION_ID','PRODUCT_QUANTITY_VARIABLE'=>'quantity','PRODUCT_PROPS_VARIABLE'=>'prop','SEF_MODE'=>'Y','SEF_FOLDER'=>'/catalog/','SEF_URL_TEMPLATES'=>['sections'=>'','section'=>'#SECTION_CODE#/','element'=>'#ELEMENT_CODE#/','compare'=>'compare/'],'CACHE_TYPE'=>'A','CACHE_TIME'=>'3600','CACHE_FILTER'=>'Y','CACHE_GROUPS'=>'Y','SET_TITLE'=>'Y','SET_STATUS_404'=>'Y','SHOW_404'=>'N','USE_FILTER'=>'N','USE_COMPARE'=>'N','USE_REVIEW'=>'N','USE_STORE'=>'N','USE_MAIN_ELEMENT_SECTION'=>'Y','PAGE_ELEMENT_COUNT'=>'12','LINE_ELEMENT_COUNT'=>'3','LIST_PROPERTY_CODE'=>['PRICE','SKU','STOCK','PHOTO','IMAGE_URL','CATEGORY'],'DETAIL_PROPERTY_CODE'=>['PRICE','SKU','STOCK','PHOTO','IMAGE_URL','CATEGORY'],'PRICE_CODE'=>[],'USE_PRICE_COUNT'=>'N','SHOW_PRICE_COUNT'=>'1','PRICE_VAT_INCLUDE'=>'Y','PRODUCT_PROPERTIES'=>[],'USE_PRODUCT_QUANTITY'=>'N','ADD_TO_BASKET_ACTION'=>['ADD'],'DISPLAY_TOP_PAGER'=>'N','DISPLAY_BOTTOM_PAGER'=>'Y','PAGER_TEMPLATE'=>'','PAGER_SHOW_ALWAYS'=>'N','PAGER_DESC_NUMBERING'=>'N','PAGER_SHOW_ALL'=>'N','ADD_ELEMENT_CHAIN'=>'Y','COMPATIBLE_MODE'=>'Y','DISABLE_INIT_JS_IN_COMPONENT'=>'N'],false); ?>
    <?php else: ?><div class="notice">Каталог пока пуст. Новые позиции появятся здесь после добавления реальных товаров в административной панели.</div><?php endif; ?>
  </div>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>