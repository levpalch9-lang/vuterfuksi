<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Восстановление пароля');
?>
<main class="page-main"><section class="container section personal-wrap"><div class="breadcrumbs"><a href="/">Главная</a><span>/</span><a href="/personal/">Кабинет</a><span>/</span><b>Восстановление пароля</b></div>
<div class="personal-intro"><p class="eyebrow">NORDEN ACCOUNT</p><h1>Вернём <em>доступ.</em></h1><p>Укажи e-mail или логин, чтобы получить инструкцию.</p></div>
<div class="contact-form-wrap"><?php $APPLICATION->IncludeComponent('bitrix:system.auth.forgotpasswd','.default',['SHOW_ERRORS'=>'Y','SHOW_LOGIN'=>'Y','SHOW_EMAIL'=>'Y','USE_CAPTCHA'=>'Y','AUTH_AUTH_URL'=>'/personal/'],false); ?></div>
</section></main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>