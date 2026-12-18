<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Контакты');
$nordenEmail = trim((string)COption::GetOptionString('main','email_from',''));
?>
<main class="page-main">
<section class="page-hero page-hero--contact"><div class="container"><p class="eyebrow eyebrow--light">LET'S TALK</p><h1>Есть идея <em>маршрута?</em></h1><p>Поможем подобрать снаряжение и ответим на вопросы.</p></div></section>
<section class="container section contact-layout">
  <div class="contact-details"><p class="eyebrow">КОНТАКТЫ</p><h2>На связи,<br><em>когда нужно.</em></h2><div class="contact-item"><span>Телефон</span><a href="tel:+78005550142">8 800 555-01-42</a></div><div class="contact-item"><span>Почта</span><?php if ($nordenEmail !== ''): ?><a href="mailto:<?=htmlspecialcharsbx($nordenEmail)?>"><?=htmlspecialcharsbx($nordenEmail)?></a><?php else: ?><b>Напишите нам через форму ниже</b><?php endif; ?></div><div class="contact-item"><span>Время работы</span><b>Ежедневно · 10:00–20:00</b></div><p class="contact-caption">Ответим на заявку в течение одного рабочего дня.</p></div>
  <div class="contact-form-wrap"><h3>Напишите нам</h3><p>Расскажите, что планируете — подскажем с выбором.</p>
  <?php $APPLICATION->IncludeComponent('bitrix:main.feedback','.default',['USE_CAPTCHA'=>'N','OK_TEXT'=>'Спасибо! Ваше обращение отправлено.','EMAIL_TO'=>$nordenEmail,'REQUIRED_FIELDS'=>['NAME','EMAIL','MESSAGE'],'EVENT_MESSAGE_ID'=>[],'AJAX_MODE'=>'N','AJAX_OPTION_JUMP'=>'N','AJAX_OPTION_STYLE'=>'Y','AJAX_OPTION_HISTORY'=>'N'],false); ?>
  </div>
</section></main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>