<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$months=[1=>'января','февраля','марта','апреля','мая','июня','июля','августа','сентября','октября','ноября','декабря'];
foreach ($arResult['ITEMS'] as &$item) {
  $timestamp=MakeTimeStamp($item['ACTIVE_FROM'] ?: $item['DATE_CREATE']);
  $item['NORDEN_DATE']=(int)date('j',$timestamp).' '.$months[(int)date('n',$timestamp)].' '.date('Y',$timestamp);
  $item['NORDEN_IMAGE']=$item['PREVIEW_PICTURE']['SRC'] ?: ($item['PROPERTIES']['IMAGE_URL']['VALUE'] ?? '');
}
unset($item);