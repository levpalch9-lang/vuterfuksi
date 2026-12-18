<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$items = $arResult['ITEMS'] ?? [];
?>
<?php if (!$items): ?>
  <p class="empty-note">В этой категории пока нет товаров.</p>
<?php else: ?>
  <div class="product-grid">
    <?php foreach ($items as $item):
      $props = $item['PROPERTIES'] ?? [];
      $image = $item['PREVIEW_PICTURE']['SRC'] ?? '';
      if ($image === '') {
          $photo = $props['PHOTO']['VALUE'] ?? '';
          if (is_array($photo)) $photo = reset($photo);
          if (is_numeric($photo) && (int)$photo > 0) $image = CFile::GetPath((int)$photo);
      }
      if ($image === '') $image = (string)($props['IMAGE_URL']['VALUE'] ?? '');
      $price = is_numeric($props['PRICE']['VALUE'] ?? null) ? (float)$props['PRICE']['VALUE'] : null;
      $stock = is_numeric($props['STOCK']['VALUE'] ?? null) ? (int)$props['STOCK']['VALUE'] : 0;
      $url = $item['DETAIL_PAGE_URL'] ?: '/catalog/'.rawurlencode((string)$item['CODE']).'/';
      $category = trim((string)($props['CATEGORY']['VALUE'] ?? ''));
    ?>
      <article class="product-card">
        <a class="product-card__image" href="<?=htmlspecialcharsbx($url)?>">
          <?php if ($image): ?><img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($item['NAME'])?>" loading="lazy" decoding="async"><?php endif; ?>
          <span class="product-card__badge"><?=$stock > 0 ? 'В наличии' : 'Уточняйте наличие'?></span>
        </a>
        <div class="product-card__body">
          <p class="product-card__category"><?=htmlspecialcharsbx($category !== '' ? $category : 'NORDEN OUTDOOR')?></p>
          <h3><a href="<?=htmlspecialcharsbx($url)?>"><?=htmlspecialcharsbx($item['NAME'])?></a></h3>
          <div class="product-card__bottom">
            <strong><?=$price !== null ? number_format($price,0,',',' ').' ₽' : 'Цена уточняется'?></strong>
            <a href="<?=htmlspecialcharsbx($url)?>" aria-label="Подробнее о товаре">↗</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php if (($arParams['DISPLAY_BOTTOM_PAGER'] ?? 'N') === 'Y') echo $arResult['NAV_STRING']; ?>
<?php endif; ?>
