<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
?>
<?php if (!empty($arResult['ITEM'])):
  $item = $arResult['ITEM'];
  $image = '';
  if (!empty($item['PREVIEW_PICTURE'])) {
      $image = CFile::GetPath((int)$item['PREVIEW_PICTURE']);
  }
  if ($image === '' && !empty($item['PROPERTY_PHOTO_VALUE'])) {
      $photoId = is_array($item['PROPERTY_PHOTO_VALUE']) ? reset($item['PROPERTY_PHOTO_VALUE']) : $item['PROPERTY_PHOTO_VALUE'];
      if (is_numeric($photoId) && (int)$photoId > 0) $image = CFile::GetPath((int)$photoId);
  }
  if ($image === '') $image = (string)($item['PROPERTY_IMAGE_URL_VALUE'] ?? '');
  $price = is_numeric($item['PROPERTY_PRICE_VALUE'] ?? null) ? (float)$item['PROPERTY_PRICE_VALUE'] : null;
  $url = $item['DETAIL_PAGE_URL'] ?: '/catalog/'.rawurlencode((string)$item['CODE']).'/';
?>
<article class="random-product">
  <p class="eyebrow">СЛУЧАЙНЫЙ ВЫБОР NORDEN</p>
  <div class="random-product__inner">
    <?php if ($image): ?><img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($item['NAME'])?>" loading="lazy" decoding="async"><?php endif; ?>
    <div>
      <h3><?=htmlspecialcharsbx($item['NAME'])?></h3>
      <?php if (trim((string)$item['PREVIEW_TEXT']) !== ''): ?><p><?=htmlspecialcharsbx(strip_tags((string)$item['PREVIEW_TEXT']))?></p><?php endif; ?>
      <?php if ($price !== null): ?><strong><?=number_format($price,0,',',' ')?> ₽</strong><?php endif; ?>
      <a class="button button--dark" href="<?=htmlspecialcharsbx($url)?>">Подробнее ↗</a>
    </div>
  </div>
</article>
<?php endif; ?>
