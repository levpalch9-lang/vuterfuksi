<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$image=$arResult['DETAIL_PICTURE']['SRC'] ?: ($arResult['PROPERTIES']['IMAGE_URL']['VALUE'] ?? '');
?>
<article class="article-detail"><div class="breadcrumbs"><a href="/">Главная</a><span>/</span><a href="/news/">Новости</a><span>/</span><b><?=htmlspecialcharsbx($arResult['NAME'])?></b></div>
<p class="eyebrow"><?=htmlspecialcharsbx($arResult['DISPLAY_ACTIVE_FROM'])?></p><h1><?=htmlspecialcharsbx($arResult['NAME'])?></h1>
<?php if ($image): ?><img class="article-detail__image" src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($arResult['NAME'])?>"><?php endif; ?>
<div class="article-detail__text"><?=$arResult['DETAIL_TEXT'] ?: htmlspecialcharsbx($arResult['PREVIEW_TEXT'])?></div><a class="text-link" href="/news/">← Все материалы</a></article>