<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Курсы валют');

$rates = null;
$ratesDate = '';
$cache = new CPHPCache();
$cacheId = 'norden_cbr_rates_v2';
$cachePath = '/norden/exchange';

if ($cache->InitCache(3600,$cacheId,$cachePath)) {
    $vars = $cache->GetVars();
    $rates = $vars['RATES'] ?? null;
    $ratesDate = (string)($vars['DATE'] ?? '');
} elseif ($cache->StartDataCache()) {
    $xmlRaw = false;
    if (function_exists('curl_init')) {
        $ch = curl_init('https://www.cbr.ru/scripts/XML_daily.asp');
        curl_setopt_array($ch,[
            CURLOPT_RETURNTRANSFER=>true,
            CURLOPT_CONNECTTIMEOUT=>5,
            CURLOPT_TIMEOUT=>12,
            CURLOPT_SSL_VERIFYPEER=>true,
            CURLOPT_SSL_VERIFYHOST=>2,
            CURLOPT_FOLLOWLOCATION=>false,
            CURLOPT_HTTPHEADER=>['Accept: application/xml'],
            CURLOPT_USERAGENT=>'NORDEN currency rates reader',
        ]);
        $xmlRaw = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($httpCode < 200 || $httpCode >= 300) $xmlRaw = false;
    }

    $xml = $xmlRaw ? simplexml_load_string($xmlRaw,'SimpleXMLElement',LIBXML_NONET | LIBXML_NOBLANKS) : false;
    if ($xml && isset($xml->Valute)) {
        $wanted = ['USD','EUR','CNY'];
        $rates = [];
        foreach ($xml->Valute as $item) {
            $code = (string)$item->CharCode;
            if (!in_array($code,$wanted,true)) continue;
            $hasUnitRate = isset($item->VunitRate) && trim((string)$item->VunitRate) !== '';
            $valueText = $hasUnitRate ? (string)$item->VunitRate : (string)$item->Value;
            $value = (float)str_replace(',','.',$valueText);
            $nominal = max(1,(float)str_replace(',','.',(string)($item->Nominal ?? '1')));
            if (!$hasUnitRate) $value /= $nominal;
            if ($value <= 0) continue;
            $rates[$code] = [
                'name'=>(string)$item->Name,
                'value'=>$value,
                'nominal'=>1,
            ];
        }
        if ($rates) {
            $ratesDate = (string)($xml['Date'] ?? '');
            $cache->EndDataCache(['RATES'=>$rates,'DATE'=>$ratesDate]);
        } else {
            $cache->AbortDataCache();
        }
    } else {
        $cache->AbortDataCache();
    }
}
?>
<main class="page-main">
  <section class="page-hero page-hero--rates"><div class="container"><p class="eyebrow eyebrow--light">FIELD TOOLS</p><h1>Курсы <em>валют.</em></h1><p>Официальные данные Банка России. Результат кэшируется на один час.</p></div></section>
  <section class="container section">
    <div class="breadcrumbs"><a href="/">Главная</a><span>/</span><b>Курсы валют</b></div>
    <?php if ($rates): ?>
      <div class="rate-grid">
        <?php foreach ($rates as $code=>$rate): ?>
          <article class="rate-card"><p><?=htmlspecialcharsbx($rate['name'])?></p><b><?=htmlspecialcharsbx($code)?></b><strong><?=number_format((float)$rate['value'],4,',',' ')?> ₽</strong><small>за 1 ед.</small></article>
        <?php endforeach; ?>
      </div>
      <?php if ($ratesDate !== ''): ?><p class="contact-caption">Дата курса ЦБ РФ: <?=htmlspecialcharsbx($ratesDate)?>. Кэширование: 60 минут.</p><?php endif; ?>
    <?php else: ?>
      <p class="notice">Сервис Банка России сейчас недоступен. Попробуйте обновить страницу позже.</p>
    <?php endif; ?>
  </section>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>
