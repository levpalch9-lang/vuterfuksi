<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('NORDEN — снаряжение для больших маршрутов');
CModule::IncludeModule('iblock');
$newsBlock = CIBlock::GetList([], ['TYPE'=>'norden','CODE'=>'news','CHECK_PERMISSIONS'=>'N'])->Fetch();
$productBlock = CIBlock::GetList([], ['TYPE'=>'norden','CODE'=>'products','CHECK_PERMISSIONS'=>'N'])->Fetch();
$productCount = $productBlock ? CIBlockElement::GetList([], ['IBLOCK_ID'=>(int)$productBlock['ID'],'ACTIVE'=>'Y'], false, false, ['ID'])->SelectedRowsCount() : 0;
$newsCount = $newsBlock ? CIBlockElement::GetList([], ['IBLOCK_ID'=>(int)$newsBlock['ID'],'ACTIVE'=>'Y'], false, false, ['ID'])->SelectedRowsCount() : 0;
?>
<main>
<section class="hero">
  <div class="hero__image" role="img" aria-label="Палатка в лесу на туристической стоянке"></div>
  <div class="container hero__inner">
    <p class="eyebrow eyebrow--light">NORDEN · OUTDOOR EQUIPMENT</p>
    <h1>Ближе к природе.<br><em>Дальше от суеты.</em></h1>
    <p class="hero__lead">Снаряжение, которому доверяют маршрут. От коротких выходных в лесу до больших горных путешествий.</p>
    <div class="hero__actions"><a class="button button--light" href="/catalog/">Выбрать снаряжение <span>↗</span></a><a class="text-link text-link--light" href="/about/">Наша философия</a></div>
    <div class="hero__note"><span class="hero__dot"></span> Продумано для настоящих приключений</div>
  </div>
  <div class="hero__vertical">GO WHERE YOU FEEL ALIVE</div>
</section>
<section class="container intro-strip">
  <p>Экипировка — это не просто вещи.<br><strong>Это уверенность на каждом километре.</strong></p>
  <div class="intro-strip__facts"><span><b>01</b> Подбор под маршрут</span><span><b>02</b> Практичные решения</span><span><b>03</b> Внимание к деталям</span></div>
</section>
<section class="section section--cream">
  <div class="container">
    <div class="section-heading"><div><p class="eyebrow">ПОДБЕРИ СВОЁ</p><h2>Снаряжение для <em>любого маршрута</em></h2></div><a class="text-link" href="/catalog/">Весь каталог <span>↗</span></a></div>
    <div class="category-grid">
      <a class="category-card category-card--large" href="/catalog/category-1/"><img src="https://images.unsplash.com/photo-1576780747827-ab3eb4f463ca?auto=format&fit=crop&w=1200&q=85" alt="Рюкзак на горном маршруте" loading="lazy"><span class="category-card__number">01</span><span class="category-card__name">Рюкзаки <i>↗</i></span></a>
      <a class="category-card" href="/catalog/category-2/"><img src="https://images.unsplash.com/photo-1563473662583-3753209fb43c?auto=format&fit=crop&w=900&q=85" alt="Палатка среди высоких деревьев" loading="lazy"><span class="category-card__number">02</span><span class="category-card__name">Палатки <i>↗</i></span></a>
      <a class="category-card" href="/catalog/category-3/"><img src="https://images.unsplash.com/photo-1707572387308-d91155320204?auto=format&fit=crop&w=900&q=85" alt="Туристические ботинки на скале" loading="lazy"><span class="category-card__number">03</span><span class="category-card__name">Обувь <i>↗</i></span></a>
      <a class="category-card" href="/catalog/category-4/"><img src="https://images.unsplash.com/photo-1630545097402-e4e79fc9b9a5?auto=format&fit=crop&w=900&q=85" alt="Компактная походная горелка" loading="lazy"><span class="category-card__number">04</span><span class="category-card__name">Кемпинг <i>↗</i></span></a>
      <a class="category-card" href="/catalog/category-5/"><img src="https://images.unsplash.com/photo-1530711654140-23ef9ad45094?auto=format&fit=crop&w=900&q=85" alt="Туристическая бутылка" loading="lazy"><span class="category-card__number">05</span><span class="category-card__name">Аксессуары <i>↗</i></span></a>
    </div>
  </div>
</section>
<section class="section container">
  <div class="section-heading"><div><p class="eyebrow">ВЫБОР ДЛЯ МАРШРУТА</p><h2>Подготовься <em>к своему пути</em></h2></div><a class="text-link" href="/catalog/">Смотреть всё <span>↗</span></a></div>
  <?php if ($productCount > 0): ?>
    <?php $APPLICATION->IncludeComponent('bitrix:catalog.section','norden',['IBLOCK_TYPE'=>'norden','IBLOCK_ID'=>(int)$productBlock['ID'],'SECTION_ID'=>0,'SECTION_CODE'=>'','SECTION_USER_FIELDS'=>[],'ELEMENT_SORT_FIELD'=>'SORT','ELEMENT_SORT_ORDER'=>'ASC','ELEMENT_SORT_FIELD2'=>'ID','ELEMENT_SORT_ORDER2'=>'DESC','FILTER_NAME'=>'','INCLUDE_SUBSECTIONS'=>'Y','SHOW_ALL_WO_SECTION'=>'Y','PAGE_ELEMENT_COUNT'=>4,'LINE_ELEMENT_COUNT'=>4,'PROPERTY_CODE'=>['PRICE','SKU','STOCK','PHOTO','IMAGE_URL','CATEGORY'],'OFFERS_LIMIT'=>0,'PRICE_CODE'=>[],'USE_PRICE_COUNT'=>'N','SHOW_PRICE_COUNT'=>'1','SET_TITLE'=>'N','SET_BROWSER_TITLE'=>'N','SET_META_KEYWORDS'=>'N','SET_META_DESCRIPTION'=>'N','SET_LAST_MODIFIED'=>'N','ADD_SECTIONS_CHAIN'=>'N','CACHE_TYPE'=>'A','CACHE_TIME'=>'3600','CACHE_GROUPS'=>'Y','DISPLAY_COMPARE'=>'N','SHOW_OLD_PRICE'=>'N','SHOW_DISCOUNT_PERCENT'=>'N','PRODUCT_DISPLAY_MODE'=>'N','HIDE_NOT_AVAILABLE'=>'N','PAGER_TEMPLATE'=>'','DISPLAY_TOP_PAGER'=>'N','DISPLAY_BOTTOM_PAGER'=>'N','COMPATIBLE_MODE'=>'Y'],false); ?>
  <?php else: ?><p class="empty-note">Каталог наполняется. Если вы ищете конкретную вещь, напишите нам — поможем сориентироваться и уточним доступность.</p><?php endif; ?>
  <?php if ($productCount > 0): ?><?php $APPLICATION->IncludeComponent('norden:random.product','.default',['IBLOCK_TYPE'=>'norden','IBLOCK_CODE'=>'products','CACHE_TYPE'=>'A','CACHE_TIME'=>'3600'],false); ?><?php endif; ?>
</section>
<section class="story-band">
  <div class="story-band__photo"></div><div class="story-band__copy"><p class="eyebrow eyebrow--light">МЫ ЗНАЕМ, ЗАЧЕМ ТЫ ИДЁШЬ</p><h2>Не продаём вещи.<br><em>Помогаем собирать впечатления.</em></h2><p>При выборе снаряжения важно учитывать три вещи: надёжность, функциональность и вес. Без лишнего — только то, что действительно нужно на маршруте.</p><a class="button button--outline-light" href="/about/">Узнать о нас <span>↗</span></a></div>
</section>
<section class="section container">
  <div class="section-heading"><div><p class="eyebrow">ЗАПИСКИ С МАРШРУТОВ</p><h2>Жизнь <em>вне города</em></h2></div><a class="text-link" href="/news/">Все материалы <span>↗</span></a></div>
  <?php if ($newsCount > 0): ?>
    <?php $APPLICATION->IncludeComponent('bitrix:news.list','norden',['IBLOCK_TYPE'=>'norden','IBLOCK_ID'=>(int)$newsBlock['ID'],'NEWS_COUNT'=>'3','SORT_BY1'=>'ACTIVE_FROM','SORT_ORDER1'=>'DESC','SORT_BY2'=>'SORT','SORT_ORDER2'=>'ASC','FILTER_NAME'=>'','FIELD_CODE'=>['NAME','PREVIEW_TEXT','PREVIEW_PICTURE','DATE_ACTIVE_FROM','DETAIL_PAGE_URL'],'PROPERTY_CODE'=>['PHOTO','IMAGE_URL','TAG'],'CHECK_DATES'=>'Y','DETAIL_URL'=>'/news/#ELEMENT_CODE#/','ACTIVE_DATE_FORMAT'=>'d.m.Y','SET_TITLE'=>'N','SET_BROWSER_TITLE'=>'N','SET_META_KEYWORDS'=>'N','SET_META_DESCRIPTION'=>'N','SET_LAST_MODIFIED'=>'N','INCLUDE_IBLOCK_INTO_CHAIN'=>'N','ADD_SECTIONS_CHAIN'=>'N','CACHE_TYPE'=>'A','CACHE_TIME'=>'1800','CACHE_FILTER'=>'N','CACHE_GROUPS'=>'Y','DISPLAY_TOP_PAGER'=>'N','DISPLAY_BOTTOM_PAGER'=>'N','PAGER_SHOW_ALL'=>'N'],false); ?>
  <?php else: ?><p class="empty-note">Материалы скоро появятся. Пока можно задать вопрос через форму обратной связи.</p><?php endif; ?>
</section>
<section class="newsletter section--cream"><div class="container newsletter__inner"><div><p class="eyebrow">ОСТАВАЙСЯ НА СВЯЗИ</p><h2>Следующий маршрут<br><em>начинается здесь.</em></h2></div><a href="/contacts/" class="button button--dark">Связаться с нами <span>↗</span></a></div></section>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>
