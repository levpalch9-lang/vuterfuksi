<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

$images = [
    'category-1' => 'https://images.unsplash.com/photo-1678084559483-65e6ba4d9aba?auto=format&fit=crop&w=1200&q=85',
    'category-2' => 'https://images.unsplash.com/photo-1631740694409-580a251e4ab8?auto=format&fit=crop&w=900&q=85',
    'category-3' => 'https://images.unsplash.com/photo-1689163745514-ecca45d51f0e?auto=format&fit=crop&w=900&q=85',
    'category-4' => 'https://images.unsplash.com/photo-1742799050770-8073eac5304a?auto=format&fit=crop&w=900&q=85',
    'category-5' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=85',
];
$sections = $arResult['SECTIONS'] ?? [];
?>
<?php if ($sections): ?>
  <div class="category-grid catalog-category-grid">
    <?php foreach ($sections as $index => $section):
      $image = $section['PICTURE']['SRC'] ?? ($images[$section['CODE']] ?? '');
      $url = $section['SECTION_PAGE_URL'] ?: '/catalog/'.rawurlencode((string)$section['CODE']).'/';
    ?>
      <a class="category-card<?=$index === 0 ? ' category-card--large' : ''?>" href="<?=htmlspecialcharsbx($url)?>">
        <?php if ($image): ?><img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($section['NAME'])?>" loading="lazy"><?php endif; ?>
        <span class="category-card__number"><?=str_pad((string)($index + 1),2,'0',STR_PAD_LEFT)?></span>
        <span class="category-card__name"><?=htmlspecialcharsbx($section['NAME'])?> <i>↗</i></span>
      </a>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <p class="empty-note">Категории пока не созданы. Запустите установщик NORDEN.</p>
<?php endif; ?>
