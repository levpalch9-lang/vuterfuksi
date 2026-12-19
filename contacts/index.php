<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Контакты');
$nordenEmail = trim((string)COption::GetOptionString('main','email_from',''));
$feedbackTemplateId = (int)COption::GetOptionString('norden','feedback_event_template_id','0');
?>
<main class="page-main">
<section class="page-hero page-hero--contact"><div class="container"><p class="eyebrow eyebrow--light">LET'S TALK</p><h1>Есть идея <em>маршрута?</em></h1><p>Расскажите, что планируете — поможем разобраться с выбором снаряжения.</p></div></section>
<section class="container section contact-layout">
  <div class="contact-details">
    <p class="eyebrow">СВЯЗЬ С NORDEN</p><h2>Обсудим<br><em>ваш маршрут.</em></h2>
    <div class="contact-item"><span>Почта</span><?php if ($nordenEmail !== ''): ?><a href="mailto:<?=htmlspecialcharsbx($nordenEmail)?>"><?=htmlspecialcharsbx($nordenEmail)?></a><?php else: ?><b>Оставьте сообщение через форму</b><?php endif; ?></div>
    <div class="contact-item"><span>Обращения</span><b>Через форму обратной связи</b></div>
    <p class="contact-caption">Укажите удобный способ ответа и подробно опишите вопрос.</p>
    <div class="contact-photo-card"><img src="https://images.unsplash.com/photo-1707572387308-d91155320204?auto=format&fit=crop&w=1100&q=85" alt="Путешественник на горной тропе" loading="lazy"><span>НАЧНИ СВОЙ СЛЕДУЮЩИЙ МАРШРУТ</span></div>
  </div>
  <div class="contact-form-wrap"><h3>Напишите нам</h3><p>Заполните форму — сообщение поступит ответственному сотруднику сайта.</p>
  <?php $APPLICATION->IncludeComponent('bitrix:main.feedback','.default',['USE_CAPTCHA'=>'Y','OK_TEXT'=>'Спасибо! Ваше обращение отправлено.','EMAIL_TO'=>$nordenEmail,'REQUIRED_FIELDS'=>['NAME','EMAIL','MESSAGE'],'EVENT_MESSAGE_ID'=>$feedbackTemplateId > 0 ? [$feedbackTemplateId] : [],'AJAX_MODE'=>'N','AJAX_OPTION_JUMP'=>'N','AJAX_OPTION_STYLE'=>'Y','AJAX_OPTION_HISTORY'=>'N'],false); ?>
  </div>
</section></main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>
