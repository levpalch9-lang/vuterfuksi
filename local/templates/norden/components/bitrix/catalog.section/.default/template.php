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
      $image = $item['PREVIEW_PICTURE']['SRC'] ?? ($props['IMAGE_URL']['VALUE'] ?? '');
      $price = (float)($props['PRICE']['VALUE'] ?? 0);
      $stock = (int)($props['STOCK']['VALUE'] ?? 0);
      $url = $item['DETAIL_PAGE_URL'] ?: '/catalog/'.rawurlencode((string)$item['CODE']).'/';
    ?>
      <article class="product-card">
        <a class="product-card__image" href="<?=htmlspecialcharsbx($url)?>">
          <?php if ($image): ?><img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($item['NAME'])?>" loading="lazy"><?php endif; ?>
          <span class="product-card__badge"><?=$stock > 0 ? 'В наличии' : 'Под заказ'?></span>
        </a>
        <div class="product-card__body">
          <p class="product-card__category"><?=htmlspecialcharsbx((string)($props['CATEGORY']['VALUE'] ?? 'NORDEN OUTDOOR'))?></p>
          <h3><a href="<?=htmlspecialcharsbx($url)?>"><?=htmlspecialcharsbx($item['NAME'])?></a></h3>
          <div class="product-card__bottom"><strong><?=number_format($price,0,'.',' ')?> ₽</strong><a href="<?=htmlspecialcharsbx($url)?>" aria-label="Подробнее о товаре">↗</a></div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php if (($arParams['DISPLAY_BOTTOM_PAGER'] ?? 'N') === 'Y') echo $arResult['NAV_STRING']; ?>
<?php endif; ?>
