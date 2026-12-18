<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

if (!empty($arResult['VARIABLES']['ELEMENT_CODE'])) {
    include __DIR__.'/detail.php';
} elseif (!empty($arResult['VARIABLES']['SECTION_CODE']) || !empty($arResult['VARIABLES']['SECTION_ID'])) {
    include __DIR__.'/section.php';
} else {
    include __DIR__.'/news.php';
}
