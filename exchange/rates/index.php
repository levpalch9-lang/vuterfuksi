<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Курсы валют');
$rates = null;
$cache = new CPHPCache();
$cacheId = 'norden_cbr_rates_v1';
$cachePath = '/norden/exchange';
if ($cache->InitCache(3600,$cacheId,$cachePath)) {
  $vars = $cache->GetVars();
  $rates = $vars['RATES'];
} elseif ($cache->StartDataCache()) {
  $json = false;
  if (function_exists('curl_init')) {
    $ch = curl_init('https://www.cbr-xml-daily.ru/daily_json.js');
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>10,CURLOPT_SSL_VERIFYPEER=>true]);
    $json = curl_exec($ch); curl_close($ch);
  }
  $data = $json ? json_decode($json,true) : null;
  if (!empty($data['Valute'])) {
    $rates = [];
    foreach (['USD','EUR','CNY'] as $code) if (!empty($data['Valute'][$code])) $rates[$code] = ['name'=>$data['Valute'][$code]['Name'],'value'=>$data['Valute'][$code]['Value'],'nominal'=>$data['Valute'][$code]['Nominal']];
    $cache->EndDataCache(['RATES'=>$rates]);
  } else { $cache->AbortDataCache(); }
}
?>
<main class="page-main"><section class="page-hero page-hero--rates"><div class="container"><p class="eyebrow eyebrow--light">FIELD TOOLS</p><h1>Курсы <em>валют.</em></h1><p>Демонстрация получения данных внешнего сервиса с кэшированием на один час.</p></div></section><section class="container section"><div class="breadcrumbs"><a href="/">Главная</a><span>/</span><b>Курсы валют</b></div>
<?php if ($rates): ?><div class="rate-grid"><?php foreach($rates as $code=>$rate): ?><article class="rate-card"><p><?=htmlspecialcharsbx($rate['name'])?></p><b><?=htmlspecialcharsbx($code)?></b><strong><?=number_format((float)$rate['value'],2,',',' ')?> ₽</strong><small>за <?=htmlspecialcharsbx($rate['nominal'])?> ед.</small></article><?php endforeach; ?></div><p class="contact-caption">Данные обновляются не чаще одного раза в час.</p><?php else: ?><p class="notice">Не удалось получить данные внешнего сервиса. Попробуйте обновить страницу позже.</p><?php endif; ?>
</section></main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>