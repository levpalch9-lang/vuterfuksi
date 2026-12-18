<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Новости и маршруты');
CModule::IncludeModule('iblock');
$block = CIBlock::GetList([], ['TYPE'=>'norden','CODE'=>'news','CHECK_PERMISSIONS'=>'N'])->Fetch();
?>
<main class="page-main">
  <section class="page-hero page-hero--news"><div class="container"><p class="eyebrow eyebrow--light">FIELD NOTES</p><h1>Истории <em>снаружи.</em></h1><p>Маршруты, советы и заметки команды NORDEN.</p></div></section>
  <div class="container section"><div class="breadcrumbs"><a href="/">Главная</a><span>/</span><b>Новости</b></div>
  <?php if ($block): ?>
  <?php $APPLICATION->IncludeComponent('bitrix:news','.default',['IBLOCK_TYPE'=>'norden','IBLOCK_ID'=>(int)$block['ID'],'NEWS_COUNT'=>'9','USE_SEARCH'=>'N','USE_RSS'=>'Y','RSS_TTL'=>'24','RSS_SECTION'=>'Y','RSS_YANDEX'=>'N','USE_RATING'=>'N','USE_CATEGORIES'=>'N','USE_REVIEW'=>'N','USE_FILTER'=>'N','SORT_BY1'=>'ACTIVE_FROM','SORT_ORDER1'=>'DESC','SORT_BY2'=>'SORT','SORT_ORDER2'=>'ASC','CHECK_DATES'=>'Y','SEF_MODE'=>'Y','SEF_FOLDER'=>'/news/','SEF_URL_TEMPLATES'=>['news'=>'','section'=>'','detail'=>'#ELEMENT_CODE#/','search'=>'search/','rss'=>'rss/'],'CACHE_TYPE'=>'A','CACHE_TIME'=>'1800','CACHE_FILTER'=>'N','CACHE_GROUPS'=>'Y','SET_TITLE'=>'Y','SET_STATUS_404'=>'Y','SHOW_404'=>'N','INCLUDE_IBLOCK_INTO_CHAIN'=>'N','ADD_ELEMENT_CHAIN'=>'Y','LIST_FIELD_CODE'=>['NAME','PREVIEW_TEXT','PREVIEW_PICTURE','DATE_ACTIVE_FROM'],'LIST_PROPERTY_CODE'=>['PHOTO','IMAGE_URL','TAG'],'DETAIL_FIELD_CODE'=>['NAME','PREVIEW_TEXT','PREVIEW_PICTURE','DETAIL_TEXT','DETAIL_PICTURE','DATE_ACTIVE_FROM'],'DETAIL_PROPERTY_CODE'=>['PHOTO','IMAGE_URL','TAG'],'PAGER_TEMPLATE'=>'','DISPLAY_TOP_PAGER'=>'N','DISPLAY_BOTTOM_PAGER'=>'Y','PAGER_SHOW_ALWAYS'=>'N','PAGER_SHOW_ALL'=>'N','ACTIVE_DATE_FORMAT'=>'d.m.Y','USE_PERMISSIONS'=>'N','STRICT_SECTION_CHECK'=>'N'],false); ?>
  <?php else: ?><div class="notice">Материалы скоро появятся. Пока можно задать вопрос через форму обратной связи.</div><?php endif; ?></div>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>