<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Подтверждение регистрации');
?>
<main class="page-main"><section class="container section personal-wrap">
  <div class="breadcrumbs"><a href="/">Главная</a><span>/</span><a href="/personal/">Кабинет</a><span>/</span><b>Подтверждение</b></div>
  <div class="personal-intro"><p class="eyebrow">NORDEN ACCOUNT</p><h1>Подтвердите <em>почту.</em></h1><p>Перейдите по ссылке из письма или введите код подтверждения.</p></div>
  <?php if (isset($_GET['check']) && !isset($_GET['confirm_user_id'])): ?>
    <div class="notice notice--success">Мы отправили письмо для подтверждения регистрации на указанный вами e-mail. Откройте ссылку из письма, чтобы активировать аккаунт.</div>
  <?php endif; ?>
  <div class="contact-form-wrap auth-form-wrap">
    <?php $APPLICATION->IncludeComponent('bitrix:system.auth.confirmation','.default',['USER_ID'=>'confirm_user_id','CONFIRM_CODE'=>'confirm_code','LOGIN'=>'login'],false); ?>
  </div>
</section></main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>
