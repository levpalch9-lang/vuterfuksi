<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$templateAssets = htmlspecialcharsbx(SITE_TEMPLATE_PATH);
$assetVersion = '20261219-7';
$currentPage = (string)$APPLICATION->GetCurPage(false);
?><!doctype html>
<html lang="ru">
<head>
  <meta charset="<?=LANG_CHARSET?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php $APPLICATION->ShowHead(); ?>
  <link rel="stylesheet" href="<?=$templateAssets?>/style.css?v=<?=$assetVersion?>">
  <link rel="stylesheet" href="<?=$templateAssets?>/components.css?v=<?=$assetVersion?>">
  <link rel="stylesheet" href="<?=$templateAssets?>/info-pages.css?v=<?=$assetVersion?>">
  <title><?php $APPLICATION->ShowTitle(); ?> | NORDEN</title>
  <meta name="theme-color" content="#263a30">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<?php $APPLICATION->ShowPanel(); ?>
<div class="site-shell">
<header class="site-header"><div class="container site-header__inner">
  <a class="brand" href="/" aria-label="NORDEN — на главную"><span class="brand__mark">N</span><span class="brand__word">NORDEN<small>OUTDOOR EQUIPMENT</small></span></a>
  <nav class="main-nav" aria-label="Главное меню">
    <ul>
      <li><a href="/catalog/"<?php if (strpos($currentPage, '/catalog') === 0) echo ' class="is-active"'; ?>>Каталог</a></li>
      <li><a href="/about/"<?php if (strpos($currentPage, '/about') === 0) echo ' class="is-active"'; ?>>О компании</a></li>
      <li><a href="/news/"<?php if (strpos($currentPage, '/news') === 0) echo ' class="is-active"'; ?>>Журнал</a></li>
      <li><a href="/contacts/"<?php if (strpos($currentPage, '/contacts') === 0) echo ' class="is-active"'; ?>>Контакты</a></li>
    </ul>
  </nav>
  <div class="header-actions"><a class="header-account" href="/personal/" aria-label="Личный кабинет">Аккаунт <span>↗</span></a><button class="mobile-menu-toggle" type="button" aria-label="Открыть меню" aria-expanded="false"><span></span><span></span></button></div>
</div></header>
