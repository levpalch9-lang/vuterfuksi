<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$props=$arResult['DISPLAY_PROPERTIES'] ?? [];
$image=$arResult['DETAIL_PICTURE']['SRC'] ?: ($props['IMAGE_URL']['VALUE'] ?? '');
$price=(float)($props['PRICE']['VALUE'] ?? 0);
$stock=(int)($props['STOCK']['VALUE'] ?? 0);
?>
<article class="product-detail"><div class="product-detail__image"><?php if ($image): ?><img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($arResult['NAME'])?>"><?php endif; ?></div>
<div class="product-detail__info"><p class="eyebrow"><?=htmlspecialcharsbx($props['CATEGORY']['VALUE'] ?? 'NORDEN EQUIPMENT')?></p><h1><?=htmlspecialcharsbx($arResult['NAME'])?></h1><p class="product-detail__description"><?=$arResult['DETAIL_TEXT'] ?: htmlspecialcharsbx($arResult['PREVIEW_TEXT'])?></p><strong class="product-detail__price"><?=number_format($price,0,'.',' ')?> ₽</strong><p class="product-detail__stock"><?=$stock>0?'В наличии':'Под заказ'?></p><a class="button button--dark" href="/contacts/">Уточнить наличие ↗</a></div></article>