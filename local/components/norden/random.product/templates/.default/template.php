<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<?php if (!empty($arResult['ITEM'])): $item=$arResult['ITEM']; $image=$item['PREVIEW_PICTURE'] ? CFile::GetPath($item['PREVIEW_PICTURE']) : $item['PROPERTY_IMAGE_URL_VALUE']; ?>
<article class="random-product"><p class="eyebrow">СЛУЧАЙНЫЙ ВЫБОР NORDEN</p><div class="random-product__inner">
<?php if ($image): ?><img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($item['NAME'])?>" loading="lazy"><?php endif; ?>
<div><h3><?=htmlspecialcharsbx($item['NAME'])?></h3><p><?=htmlspecialcharsbx($item['PREVIEW_TEXT'])?></p><strong><?=number_format((float)$item['PROPERTY_PRICE_VALUE'],0,'.',' ')?> ₽</strong><a class="button button--dark" href="/catalog/<?=htmlspecialcharsbx($item['CODE'])?>/">Подробнее ↗</a></div>
</div></article><?php endif; ?>