<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
if (!$arResult) return;
?><ul><?php foreach ($arResult as $item): ?><li><a href="<?=htmlspecialcharsbx($item['LINK'])?>"<?php if ($item['SELECTED']): ?> class="is-active" aria-current="page"<?php endif; ?>><?=htmlspecialcharsbx($item['TEXT'])?></a></li><?php endforeach; ?></ul>