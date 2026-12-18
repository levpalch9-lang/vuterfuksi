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
$displayProperties = $arResult['DISPLAY_PROPERTIES'] ?? [];
if ($image === '') {
    $photo = $displayProperties['PHOTO']['VALUE'] ?? '';
    if (is_array($photo)) $photo = reset($photo);
    if (is_numeric($photo) && (int)$photo > 0) $image = CFile::GetPath((int)$photo);
}
if ($image === '') {
    $image = (string)($displayProperties['IMAGE_URL']['DISPLAY_VALUE'] ?? $displayProperties['IMAGE_URL']['VALUE'] ?? '');
}
$tag = $displayProperties['TAG']['DISPLAY_VALUE'] ?? ($displayProperties['TAG']['VALUE'] ?? 'NORDEN');
if (is_array($tag)) $tag = implode(', ',$tag);
$dateRaw = $arResult['ACTIVE_FROM'] ?? '';
$dateTs = $dateRaw !== '' ? MakeTimeStamp($dateRaw) : 0;
$date = $dateTs > 0 ? FormatDate('d F Y',$dateTs) : '';
$dateIso = $dateTs > 0 ? date('Y-m-d',$dateTs) : '';
$text = trim(strip_tags((string)($arResult['DETAIL_TEXT'] ?: $arResult['PREVIEW_TEXT'])));
?>
<article class="article-detail">
  <a class="text-link" href="/news/">← Все материалы</a>
  <p class="eyebrow"><?=htmlspecialcharsbx((string)$tag)?></p>
  <h1><?=htmlspecialcharsbx($arResult['NAME'])?></h1>
  <?php if ($date): ?><time datetime="<?=htmlspecialcharsbx($dateIso)?>"><?=htmlspecialcharsbx($date)?></time><?php endif; ?>
  <?php if ($image): ?><img class="article-detail__image" src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($arResult['NAME'])?>" loading="eager"><?php endif; ?>
  <?php if ($text !== ''): ?><div class="article-detail__text"><?=nl2br(htmlspecialcharsbx($text))?></div><?php endif; ?>
</article>
