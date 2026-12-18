<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>
<div class="news-grid">
<?php foreach ($arResult['ITEMS'] as $item): ?>
<article class="news-card"><a class="news-card__image" href="<?=htmlspecialcharsbx($item['DETAIL_PAGE_URL'])?>"><?php if ($item['NORDEN_IMAGE']): ?><img src="<?=htmlspecialcharsbx($item['NORDEN_IMAGE'])?>" alt="<?=htmlspecialcharsbx($item['NAME'])?>" loading="lazy"><?php endif; ?></a>
<div class="news-card__body"><time><?=htmlspecialcharsbx($item['NORDEN_DATE'])?></time><h3><a href="<?=htmlspecialcharsbx($item['DETAIL_PAGE_URL'])?>"><?=htmlspecialcharsbx($item['NAME'])?></a></h3><p><?=htmlspecialcharsbx($item['PREVIEW_TEXT'])?></p><a class="text-link" href="<?=htmlspecialcharsbx($item['DETAIL_PAGE_URL'])?>">Читать <span>↗</span></a></div></article>
<?php endforeach; ?>
</div>
<?php if ($arParams['DISPLAY_BOTTOM_PAGER'] === 'Y') echo $arResult['NAV_STRING']; ?>