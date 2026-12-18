<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

$props = $arResult['DISPLAY_PROPERTIES'] ?? ($arResult['PROPERTIES'] ?? []);
$picture = $arResult['DETAIL_PICTURE'] ?: $arResult['PREVIEW_PICTURE'];
$image = '';
if (is_array($picture) && !empty($picture['SRC'])) {
    $image = $picture['SRC'];
} elseif (is_numeric($picture) && (int)$picture > 0) {
    $image = CFile::GetPath((int)$picture);
}
if ($image === '') {
    $image = (string)($props['IMAGE_URL']['DISPLAY_VALUE'] ?? $props['IMAGE_URL']['VALUE'] ?? '');
}
$priceValue = $props['PRICE']['DISPLAY_VALUE'] ?? $props['PRICE']['VALUE'] ?? 0;
$stockValue = $props['STOCK']['DISPLAY_VALUE'] ?? $props['STOCK']['VALUE'] ?? 0;
$skuValue = $props['SKU']['DISPLAY_VALUE'] ?? $props['SKU']['VALUE'] ?? '';
$categoryValue = $props['CATEGORY']['DISPLAY_VALUE'] ?? $props['CATEGORY']['VALUE'] ?? 'NORDEN OUTDOOR';
if (is_array($priceValue)) $priceValue = reset($priceValue);
if (is_array($stockValue)) $stockValue = reset($stockValue);
if (is_array($skuValue)) $skuValue = implode(', ', $skuValue);
if (is_array($categoryValue)) $categoryValue = implode(', ', $categoryValue);
$price = (float)preg_replace('/[^0-9.]/', '', (string)$priceValue);
$stock = (int)preg_replace('/[^0-9]/', '', (string)$stockValue);
$description = $arResult['DETAIL_TEXT'] ?: $arResult['PREVIEW_TEXT'];
?>
<article class="product-detail">
  <div class="product-detail__image">
    <?php if ($image): ?>
      <img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($arResult['NAME'])?>">
    <?php else: ?>
      <div class="product-detail__placeholder">NORDEN OUTDOOR</div>
    <?php endif; ?>
  </div>
  <div class="product-detail__content">
    <p class="product-card__category"><?=htmlspecialcharsbx((string)$categoryValue)?></p>
    <h1><?=htmlspecialcharsbx($arResult['NAME'])?></h1>
    <?php if ($skuValue !== ''): ?><p class="product-detail__sku">Артикул: <?=htmlspecialcharsbx((string)$skuValue)?></p><?php endif; ?>
    <div class="product-detail__description"><?=$description?></div>
    <strong class="product-detail__price"><?=number_format($price,0,'.',' ')?> ₽</strong>
    <p class="product-detail__stock"><?=$stock > 0 ? 'В наличии · '.$stock.' шт.' : 'Уточняйте наличие'?></p>
    <a class="button button--dark" href="/contacts/?product=<?=rawurlencode((string)$arResult['NAME'])?>">Уточнить наличие <span>↗</span></a>
  </div>
</article>
