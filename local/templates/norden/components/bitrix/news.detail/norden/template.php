<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

$picture = $arResult['DETAIL_PICTURE'] ?: $arResult['PREVIEW_PICTURE'];
$image = '';
if (is_array($picture) && !empty($picture['SRC'])) {
    $image = $picture['SRC'];
} elseif (is_numeric($picture) && (int)$picture > 0) {
    $image = CFile::GetPath((int)$picture);
}
if ($image === '') {
    $image = (string)($arResult['DISPLAY_PROPERTIES']['IMAGE_URL']['DISPLAY_VALUE']
        ?? $arResult['DISPLAY_PROPERTIES']['IMAGE_URL']['VALUE']
        ?? '');
}
$tag = $arResult['DISPLAY_PROPERTIES']['TAG']['DISPLAY_VALUE']
    ?? $arResult['DISPLAY_PROPERTIES']['TAG']['VALUE']
    ?? 'NORDEN';
if (is_array($tag)) $tag = implode(', ', $tag);
$date = $arResult['DISPLAY_ACTIVE_FROM'] ?: ($arResult['ACTIVE_FROM'] ?? '');
?>
<article class="article-detail">
  <a class="text-link" href="/news/">← Все материалы</a>
  <p class="eyebrow"><?=htmlspecialcharsbx((string)$tag)?></p>
  <h1><?=htmlspecialcharsbx($arResult['NAME'])?></h1>
  <?php if ($date): ?><time><?=htmlspecialcharsbx((string)$date)?></time><?php endif; ?>
  <?php if ($image): ?><img class="article-detail__image" src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($arResult['NAME'])?>"><?php endif; ?>
  <div class="article-detail__text">
    <?php if (!empty($arResult['DETAIL_TEXT'])): ?>
      <?=$arResult['DETAIL_TEXT']?>
    <?php else: ?>
      <p><?=htmlspecialcharsbx((string)($arResult['PREVIEW_TEXT'] ?? ''))?></p>
    <?php endif; ?>
  </div>
</article>
