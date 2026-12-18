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
  $newsBlock = CIBlock::GetList([], ['TYPE'=>'norden','CODE'=>'news','CHECK_PERMISSIONS'=>'N'])->Fetch();
  $by = 'c_sort';
  $groupOrder = 'asc';
  $managerGroup = CGroup::GetList($by,$groupOrder,['STRING_ID'=>'norden_content_manager'])->Fetch();
  $managerGroupId = $managerGroup ? (int)$managerGroup['ID'] : 0;
  $isContentManager = $USER->IsAdmin() || ($managerGroupId > 0 && in_array($managerGroupId,$USER->GetUserGroupArray(),true));
?>
  <div class="personal-intro"><p class="eyebrow">NORDEN ACCOUNT</p><h1>Привет, <em><?=htmlspecialcharsbx($u['NAME'] ?: $u['LOGIN'])?>.</em></h1><p>Здесь собраны ваши данные, публикации и история заказов.</p></div>
  <div class="personal-card"><p class="eyebrow">ПРОФИЛЬ</p><p><b><?=htmlspecialcharsbx(trim($u['NAME'].' '.$u['LAST_NAME']))?></b></p><p><?=htmlspecialcharsbx($u['EMAIL'])?></p><div class="contact-form-wrap profile-form-wrap"><?php $APPLICATION->IncludeComponent('bitrix:main.profile','.default',['SET_TITLE'=>'N','AJAX_MODE'=>'N','SEND_INFO'=>'N','CHECK_RIGHTS'=>'N','USER_PROPERTY'=>[],'USER_PROPERTY_NAME'=>''],false); ?></div>
  <a href="/?logout=yes&amp;<?=htmlspecialcharsbx(bitrix_sessid_get())?>" class="text-link">Выйти из аккаунта ↗</a></div>
  <?php
  $authoredNews = [];
  if ($newsBlock) {
      $newsItems = CIBlockElement::GetList(
          ['ID'=>'DESC'],
          ['IBLOCK_ID'=>(int)$newsBlock['ID'],'CREATED_BY'=>(int)$USER->GetID(),'CHECK_PERMISSIONS'=>'N'],
          false,
          ['nTopCount'=>30],
          ['ID','NAME','CODE','ACTIVE','DATE_CREATE']
      );
      while ($newsItem = $newsItems->GetNext()) $authoredNews[] = $newsItem;
  }
  ?>
  <div class="personal-orders-heading"><div><p class="eyebrow">ВАША РАБОТА</p><h2 class="personal-orders-title">Мои публикации</h2></div><?php if ($isContentManager): ?><a class="text-link" href="/news/add/">Добавить материал ↗</a><?php else: ?><a class="text-link" href="/news/">К новостям ↗</a><?php endif; ?></div>
  <?php if ($authoredNews): ?>
    <div class="table-wrap"><table class="orders-table"><thead><tr><th>Материал</th><th>Создан</th><th>Состояние</th></tr></thead><tbody>
    <?php foreach ($authoredNews as $item): ?>
      <tr>
        <td><?php if ($item['ACTIVE']==='Y'): ?><a href="/news/<?=rawurlencode((string)$item['CODE'])?>/"><?=htmlspecialcharsbx($item['NAME'])?></a><?php else: ?><?=htmlspecialcharsbx($item['NAME'])?><?php endif; ?></td>
        <td><?=htmlspecialcharsbx((string)$item['DATE_CREATE'])?></td>
        <td><?=($item['ACTIVE']==='Y'?'Опубликована':'На модерации')?></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <?php else: ?>
    <p class="empty-note">Вы пока не добавляли публикаций.</p>
  <?php endif; ?>
  <div class="personal-orders-heading"><div><p class="eyebrow">ВАШИ ПОКУПКИ</p><h2 class="personal-orders-title">История заказов</h2></div><a class="text-link" href="/catalog/">В каталог ↗</a></div>
  <?php
  $orderRows = [];
  if ($orderBlock) {
      $orders = CIBlockElement::GetList(
          ['ID'=>'DESC'],
          ['IBLOCK_ID'=>(int)$orderBlock['ID'],'ACTIVE'=>'Y','PROPERTY_USER_ID'=>(int)$USER->GetID(),'CHECK_PERMISSIONS'=>'N'],
          false,
          ['nTopCount'=>50],
          ['ID','NAME','DATE_CREATE','PROPERTY_STATUS','PROPERTY_TOTAL','PROPERTY_PRODUCT_NAME','PROPERTY_QUANTITY']
      );
      while ($order = $orders->GetNext()) $orderRows[] = $order;
  }
  ?>
  <?php if ($orderRows): ?>
    <div class="table-wrap"><table class="orders-table"><thead><tr><th>Заказ</th><th>Дата</th><th>Состав</th><th>Статус</th><th>Сумма</th></tr></thead><tbody>
    <?php foreach ($orderRows as $order): ?>
      <tr>
        <td>#<?=intval($order['ID'])?></td>
        <td><?=htmlspecialcharsbx((string)$order['DATE_CREATE'])?></td>
        <td><?=htmlspecialcharsbx((string)$order['PROPERTY_PRODUCT_NAME_VALUE'])?><?php if ((int)$order['PROPERTY_QUANTITY_VALUE'] > 0): ?> · <?=intval($order['PROPERTY_QUANTITY_VALUE'])?> шт.<?php endif; ?></td>
        <td><?=htmlspecialcharsbx((string)($order['PROPERTY_STATUS_VALUE'] ?: 'Новый'))?></td>
        <td><?=number_format((float)$order['PROPERTY_TOTAL_VALUE'],0,',',' ')?> ₽</td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <?php else: ?>
    <div class="empty-note"><p>У вас пока нет заказов.</p><a class="text-link" href="/catalog/">Перейти в каталог <span>↗</span></a></div>
  <?php endif; ?>
<?php endif; ?>
</section></main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>
