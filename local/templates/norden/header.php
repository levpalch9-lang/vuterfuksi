<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Page\Asset;
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/style.css');
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/components.css');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/script.js');
?><!doctype html>
<html lang="ru">
<head>
  <meta charset="<?=LANG_CHARSET?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php $APPLICATION->ShowHead(); ?>
  <title><?php $APPLICATION->ShowTitle(); ?> | NORDEN</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<?php $APPLICATION->ShowPanel(); ?>
<div class="site-shell">
<header class="site-header"><div class="container site-header__inner">
  <a class="brand" href="/" aria-label="NORDEN — на главную"><span class="brand__mark">N</span><span class="brand__word">NORDEN<small>OUTDOOR EQUIPMENT</small></span></a>
  <nav class="main-nav" aria-label="Главное меню"><?php $APPLICATION->IncludeComponent('bitrix:menu','norden',['ROOT_MENU_TYPE'=>'top','MAX_LEVEL'=>'1','CHILD_MENU_TYPE'=>'left','USE_EXT'=>'Y','MENU_CACHE_TYPE'=>'A','MENU_CACHE_TIME'=>'3600','MENU_CACHE_USE_GROUPS'=>'Y','MENU_CACHE_GET_VARS'=>[]],false); ?></nav>
  <div class="header-actions"><a class="header-account" href="/personal/" aria-label="Личный кабинет">Аккаунт <span>↗</span></a><button class="mobile-menu-toggle" type="button" aria-label="Открыть меню" aria-expanded="false"><span></span><span></span></button></div>
</div></header>