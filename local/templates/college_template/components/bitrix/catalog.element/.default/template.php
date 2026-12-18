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
    $photoValue = $props['PHOTO']['VALUE'] ?? '';
    if (is_array($photoValue)) $photoValue = reset($photoValue);
    if (is_numeric($photoValue) && (int)$photoValue > 0) $image = CFile::GetPath((int)$photoValue);
}
if ($image === '') {
    $image = (string)($props['IMAGE_URL']['DISPLAY_VALUE'] ?? $props['IMAGE_URL']['VALUE'] ?? '');
}
$readValue = static function ($value) {
    if (is_array($value)) return implode(', ', array_map('strval', $value));
    return (string)$value;
};
$priceValue = $props['PRICE']['VALUE'] ?? '';
$stockValue = $props['STOCK']['VALUE'] ?? 0;
$skuValue = $readValue($props['SKU']['DISPLAY_VALUE'] ?? $props['SKU']['VALUE'] ?? '');
$categoryValue = $readValue($props['CATEGORY']['DISPLAY_VALUE'] ?? $props['CATEGORY']['VALUE'] ?? 'NORDEN OUTDOOR');
$price = is_numeric($priceValue) ? (float)$priceValue : null;
$stock = is_numeric($stockValue) ? (int)$stockValue : 0;
$description = trim(strip_tags((string)($arResult['DETAIL_TEXT'] ?: $arResult['PREVIEW_TEXT'])));
?>
<article class="product-detail">
  <div class="product-detail__image">
    <?php if ($image): ?>
      <img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($arResult['NAME'])?>" loading="eager">
    <?php else: ?>
      <div class="product-detail__placeholder">NORDEN OUTDOOR</div>
    <?php endif; ?>
  </div>
  <div class="product-detail__content">
    <p class="product-card__category"><?=htmlspecialcharsbx($categoryValue)?></p>
    <h1><?=htmlspecialcharsbx($arResult['NAME'])?></h1>
    <?php if ($skuValue !== ''): ?><p class="product-detail__sku">Артикул: <?=htmlspecialcharsbx($skuValue)?></p><?php endif; ?>
    <?php if ($description !== ''): ?><div class="product-detail__description"><?=nl2br(htmlspecialcharsbx($description))?></div><?php endif; ?>
    <?php if ($price !== null): ?><strong class="product-detail__price"><?=number_format($price,0,',',' ')?> ₽</strong><?php else: ?><strong class="product-detail__price">Цена уточняется</strong><?php endif; ?>
    <p class="product-detail__stock"><?=$stock > 0 ? 'В наличии · '.intval($stock).' шт.' : 'Уточняйте наличие'?></p>
    <?php if ($price !== null): ?>
      <a class="button button--dark" href="/personal/order/?product=<?=intval($arResult['ID'])?>">Оформить заказ <span>↗</span></a>
    <?php else: ?>
      <a class="button button--dark" href="/contacts/?product=<?=rawurlencode((string)$arResult['NAME'])?>">Уточнить стоимость <span>↗</span></a>
    <?php endif; ?>
  </div>
</article>
