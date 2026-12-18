<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * Подготавливает локализованную дату для карточек новостей.
 * В шаблоне используется вид: «13 апреля 2026».
 */
foreach ($arResult['ITEMS'] as &$item) {
    $sourceDate = $item['ACTIVE_FROM'] ?? $item['DATE_ACTIVE_FROM'] ?? '';
    $timestamp = $sourceDate !== '' ? MakeTimeStamp($sourceDate) : 0;
    $item['NORDEN_DATE_RU'] = $timestamp > 0 ? FormatDate('d F Y', $timestamp) : '';
    $item['NORDEN_DATE_ISO'] = $timestamp > 0 ? date('Y-m-d', $timestamp) : '';
}
unset($item);
