<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Регистрация в NORDEN');
?>
<main class="page-main"><section class="container section personal-wrap"><div class="breadcrumbs"><a href="/">Главная</a><span>/</span><a href="/personal/">Кабинет</a><span>/</span><b>Регистрация</b></div>
<div class="personal-intro"><p class="eyebrow">NORDEN ACCOUNT</p><h1>Создай свой <em>аккаунт.</em></h1><p>Сохраняй историю заказов и планируй следующие маршруты.</p></div>
<div class="contact-form-wrap"><?php $APPLICATION->IncludeComponent('bitrix:main.register','.default',['SHOW_FIELDS'=>['NAME','LAST_NAME','EMAIL'],'REQUIRED_FIELDS'=>['NAME','EMAIL'],'AUTH'=>'Y','USE_BACKURL'=>'N','SUCCESS_PAGE'=>'/personal/confirm/?check=1','SET_TITLE'=>'N','USER_PROPERTY'=>[],'USER_PROPERTY_NAME'=>'','SHOW_ANSWER'=>'N','USE_CAPTCHA'=>'Y','COMPONENT_TEMPLATE'=>'.default'],false); ?></div>
</section></main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>