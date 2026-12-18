<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$items = $arResult['ITEMS'] ?? [];
?>
<?php if (!$items): ?>
  <div class="notice">Пока нет публикаций. Новые материалы появятся здесь.</div>
<?php else: ?>
  <div class="news-grid">
    <?php foreach ($items as $item):
      $props = $item['PROPERTIES'] ?? [];
      $image = $item['PREVIEW_PICTURE']['SRC'] ?? '';
      if ($image === '') {
          $photo = $props['PHOTO']['VALUE'] ?? '';
          if (is_array($photo)) $photo = reset($photo);
          if (is_numeric($photo) && (int)$photo > 0) $image = CFile::GetPath((int)$photo);
      }
      if ($image === '') $image = (string)($props['IMAGE_URL']['VALUE'] ?? '');
      $url = $item['DETAIL_PAGE_URL'] ?: '/news/'.rawurlencode((string)$item['CODE']).'/';
      $date = $item['NORDEN_DATE_RU'] ?? ($item['DISPLAY_ACTIVE_FROM'] ?? '');
      $isoDate = $item['NORDEN_DATE_ISO'] ?? '';
      $tag = $props['TAG']['DISPLAY_VALUE'] ?? ($props['TAG']['VALUE'] ?? 'NORDEN');
      if (is_array($tag)) $tag = implode(', ', $tag);
      $preview = trim(strip_tags((string)($item['PREVIEW_TEXT'] ?? '')));
    ?>
      <article class="news-card">
        <a class="news-card__image" href="<?=htmlspecialcharsbx($url)?>" aria-label="Читать: <?=htmlspecialcharsbx($item['NAME'])?>">
          <?php if ($image): ?>
            <img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($item['NAME'])?>" loading="lazy" decoding="async">
          <?php endif; ?>
        </a>
        <div class="news-card__body">
          <p class="product-card__category"><?=htmlspecialcharsbx((string)$tag)?></p>
          <?php if ($date): ?><time<?= $isoDate ? ' datetime="'.htmlspecialcharsbx($isoDate).'"' : '' ?>><?=htmlspecialcharsbx((string)$date)?></time><?php endif; ?>
          <h3><a href="<?=htmlspecialcharsbx($url)?>"><?=htmlspecialcharsbx($item['NAME'])?></a></h3>
          <?php if ($preview !== ''): ?><p><?=htmlspecialcharsbx($preview)?></p><?php endif; ?>
          <a class="text-link" href="<?=htmlspecialcharsbx($url)?>">Читать материал <span>↗</span></a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
