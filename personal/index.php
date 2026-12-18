<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Личный кабинет');
CModule::IncludeModule('iblock');
global $USER;
?>
<main class="page-main"><section class="container section personal-wrap"><div class="breadcrumbs"><a href="/">Главная</a><span>/</span><b>Личный кабинет</b></div>
<?php if (!$USER->IsAuthorized()): ?>
  <div class="personal-intro"><p class="eyebrow">NORDEN ACCOUNT</p><h1>Ваши маршруты<br><em>и заказы.</em></h1><p>Войдите, чтобы просмотреть историю заказов.</p></div>
  <div class="contact-form-wrap auth-form-wrap"><?php $APPLICATION->IncludeComponent('bitrix:system.auth.form','.default',['REGISTER_URL'=>'/personal/register/','FORGOT_PASSWORD_URL'=>'/personal/forgot/','PROFILE_URL'=>'/personal/','SHOW_ERRORS'=>'Y'],false); ?></div>
<?php else:
  $u = CUser::GetByID((int)$USER->GetID())->Fetch();
  $orderBlock = CIBlock::GetList([], ['TYPE'=>'norden','CODE'=>'orders','CHECK_PERMISSIONS'=>'N'])->Fetch();
?>
  <div class="personal-intro"><p class="eyebrow">NORDEN ACCOUNT</p><h1>Привет, <em><?=htmlspecialcharsbx($u['NAME'] ?: $u['LOGIN'])?>.</em></h1><p>Здесь собраны ваши данные и история заказов.</p></div>
  <div class="personal-card"><p class="eyebrow">ПРОФИЛЬ</p><p><b><?=htmlspecialcharsbx(trim($u['NAME'].' '.$u['LAST_NAME']))?></b></p><p><?=htmlspecialcharsbx($u['EMAIL'])?></p><div class="contact-form-wrap profile-form-wrap"><?php $APPLICATION->IncludeComponent('bitrix:main.profile','.default',['SET_TITLE'=>'N','AJAX_MODE'=>'N','SEND_INFO'=>'N','CHECK_RIGHTS'=>'N','USER_PROPERTY'=>[],'USER_PROPERTY_NAME'=>''],false); ?></div>
  <a href="/?logout=yes" class="text-link">Выйти из аккаунта ↗</a></div>
  <h2 class="personal-orders-title">История заказов</h2>
  <?php if ($orderBlock):
    $orders = CIBlockElement::GetList(['ID'=>'DESC'],['IBLOCK_ID'=>(int)$orderBlock['ID'],'ACTIVE'=>'Y','PROPERTY_USER_ID'=>(int)$USER->GetID()],false,['nTopCount'=>20],['ID','NAME','DATE_CREATE','PROPERTY_STATUS','PROPERTY_TOTAL']);
  ?>
  <div class="table-wrap"><table class="orders-table"><thead><tr><th>Заказ</th><th>Дата</th><th>Статус</th><th>Сумма</th></tr></thead><tbody>
  <?php while($order=$orders->GetNext()): ?><tr><td>#<?=htmlspecialcharsbx($order['ID'])?> · <?=htmlspecialcharsbx($order['NAME'])?></td><td><?=htmlspecialcharsbx($order['DATE_CREATE'])?></td><td><?=htmlspecialcharsbx($order['PROPERTY_STATUS_VALUE'] ?: 'Принят')?></td><td><?=number_format((float)$order['PROPERTY_TOTAL_VALUE'],0,'.',' ')?> ₽</td></tr><?php endwhile; ?>
  </tbody></table></div>
  <?php else: ?><p class="empty-note">Пока заказов нет. Самое время выбрать снаряжение для следующего маршрута.</p><?php endif; ?>
<?php endif; ?>
</section></main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>