<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Оформление заказа');
global $USER;

if (!$USER->IsAuthorized()) {
    LocalRedirect('/personal/');
    exit;
}
if (!CModule::IncludeModule('iblock')) {
    ShowError('Модуль каталога временно недоступен.');
    require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
    return;
}

$productId = intval($_REQUEST['product'] ?? $_REQUEST['PRODUCT_ID'] ?? 0);
$productBlock = CIBlock::GetList([],['TYPE'=>'norden','CODE'=>'products','CHECK_PERMISSIONS'=>'N'])->Fetch();
$product = null;
$price = null;
$image = '';
if ($productBlock && $productId > 0) {
    $product = CIBlockElement::GetList([],[
        'IBLOCK_ID'=>(int)$productBlock['ID'],
        'ID'=>$productId,
        'ACTIVE'=>'Y',
    ],false,false,['ID','NAME','CODE','PREVIEW_PICTURE','PROPERTY_PRICE','PROPERTY_PHOTO','PROPERTY_IMAGE_URL'])->GetNext();
    if ($product && is_numeric($product['PROPERTY_PRICE_VALUE'])) {
        $price = (float)$product['PROPERTY_PRICE_VALUE'];
    }
}
$success = false;
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_bitrix_sessid()) {
    $postedProductId = intval($_POST['PRODUCT_ID'] ?? 0);
    $quantity = intval($_POST['QUANTITY'] ?? 0);
    $comment = trim((string)($_POST['COMMENT'] ?? ''));
    if (!$productBlock || $postedProductId !== $productId || !$product || $price === null) {
        $errorMessage = 'Не удалось проверить товар. Вернитесь в каталог и откройте его страницу заново.';
    } elseif ($quantity < 1 || $quantity > 99) {
        $errorMessage = 'Количество должно быть от 1 до 99.';
    } elseif (mb_strlen($comment) > 1000) {
        $errorMessage = 'Комментарий слишком длинный.';
    } else {
        $orderBlock = CIBlock::GetList([],['TYPE'=>'norden','CODE'=>'orders','CHECK_PERMISSIONS'=>'N'])->Fetch();
        if (!$orderBlock) {
            $errorMessage = 'Инфоблок заказов пока не создан. Обратитесь к администратору.';
        } else {
            $total = $price * $quantity;
            $order = new CIBlockElement();
            $orderId = $order->Add([
                'IBLOCK_ID'=>(int)$orderBlock['ID'],
                'ACTIVE'=>'Y',
                'NAME'=>'Заказ от пользователя '.$USER->GetID().' — '.$product['NAME'],
                'CREATED_BY'=>(int)$USER->GetID(),
                'PROPERTY_VALUES'=>[
                    'USER_ID'=>(int)$USER->GetID(),
                    'STATUS'=>'Новый',
                    'TOTAL'=>$total,
                    'PRODUCT_ID'=>$productId,
                    'PRODUCT_NAME'=>(string)$product['NAME'],
                    'QUANTITY'=>$quantity,
                    'UNIT_PRICE'=>$price,
                    'COMMENT'=>$comment,
                ],
            ]);
            if ($orderId) {
                $success = true;
            } else {
                $errorMessage = 'Не удалось сохранить заказ. Попробуйте ещё раз или свяжитесь с нами.';
                AddMessage2Log('Order create failed: '.$order->LAST_ERROR,'norden.order');
            }
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errorMessage = 'Сессия истекла. Обновите страницу и повторите отправку.';
}
?>
<main class="page-main"><section class="container section order-wrap">
  <div class="breadcrumbs"><a href="/">Главная</a><span>/</span><a href="/catalog/">Каталог</a><span>/</span><b>Заказ</b></div>
  <div class="personal-intro"><p class="eyebrow">NORDEN ACCOUNT</p><h1>Оформление <em>заказа.</em></h1><p>Заявка будет сохранена в вашем личном кабинете. Менеджер свяжется с вами для подтверждения.</p></div>
  <?php if ($success): ?>
    <div class="notice notice--success"><h2>Заказ принят</h2><p>Заказ сохранён в истории вашего личного кабинета.</p><a class="text-link" href="/personal/">Перейти к заказам <span>↗</span></a></div>
  <?php elseif (!$product): ?>
    <div class="notice">Товар не найден. Вернитесь в <a href="/catalog/">каталог</a> и выберите доступную позицию.</div>
  <?php else: ?>
    <?php if ($errorMessage !== ''): ?><div class="notice" role="alert"><?=htmlspecialcharsbx($errorMessage)?></div><?php endif; ?>
    <div class="order-product"><div><p class="eyebrow">ВЫ ВЫБРАЛИ</p><h2><?=htmlspecialcharsbx($product['NAME'])?></h2><strong><?=number_format((float)$price,0,',',' ')?> ₽</strong></div></div>
    <form class="order-form" method="post" action="">
      <?=bitrix_sessid_post()?>
      <input type="hidden" name="PRODUCT_ID" value="<?=intval($productId)?>">
      <label>Количество
        <input type="number" name="QUANTITY" min="1" max="99" value="<?=intval($_POST['QUANTITY'] ?? 1)?>" required>
      </label>
      <label>Комментарий к заказу
        <textarea name="COMMENT" rows="4" maxlength="1000" placeholder="Например, удобное время для звонка"><?=htmlspecialcharsbx((string)($_POST['COMMENT'] ?? ''))?></textarea>
      </label>
      <button class="button button--dark" type="submit">Подтвердить заказ <span>↗</span></button>
    </form>
  <?php endif; ?>
</section></main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>
