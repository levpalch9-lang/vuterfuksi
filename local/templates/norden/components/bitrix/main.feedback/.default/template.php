<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>
<?php
$prefillProduct = trim((string)($_GET['product'] ?? ''));
$messageValue = (string)($arResult['MESSAGE'] ?? '');
if ($messageValue === '' && $prefillProduct !== '') {
    $messageValue = 'Здравствуйте! Подскажите, пожалуйста, о наличии товара: '.$prefillProduct;
}
?>
<?php if (!empty($arResult['ERROR_MESSAGE'])): ?>
  <div class="norden-feedback-errors" role="alert">
    <?php foreach ($arResult['ERROR_MESSAGE'] as $error): ?>
      <?php ShowError($error); ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if (!empty($arResult['OK_MESSAGE'])): ?>
  <div class="mf-ok-text" role="status"><?=htmlspecialcharsbx($arResult['OK_MESSAGE'])?></div>
<?php endif; ?>

<form class="norden-feedback-form" action="<?=POST_FORM_ACTION_URI?>" method="POST">
  <?=bitrix_sessid_post()?>
  <input type="hidden" name="PARAMS_HASH" value="<?=htmlspecialcharsbx($arResult['PARAMS_HASH'])?>">

  <label for="norden-feedback-name">Ваше имя
    <input id="norden-feedback-name" type="text" name="user_name" value="<?=htmlspecialcharsbx($arResult['AUTHOR_NAME'] ?? '')?>" autocomplete="name" required>
  </label>

  <label for="norden-feedback-email">E-mail для ответа
    <input id="norden-feedback-email" type="email" name="user_email" value="<?=htmlspecialcharsbx($arResult['AUTHOR_EMAIL'] ?? '')?>" autocomplete="email" required>
  </label>

  <label for="norden-feedback-message">Сообщение
    <textarea id="norden-feedback-message" name="MESSAGE" rows="5" required><?=htmlspecialcharsbx($messageValue)?></textarea>
  </label>

  <?php if (($arParams['USE_CAPTCHA'] ?? 'N') === 'Y'): ?>
    <div class="norden-feedback-captcha">
      <input type="hidden" name="captcha_sid" value="<?=htmlspecialcharsbx($arResult['capCode'] ?? '')?>">
      <img src="/bitrix/tools/captcha.php?captcha_sid=<?=htmlspecialcharsbx($arResult['capCode'] ?? '')?>" alt="Защитный код">
      <label for="norden-feedback-captcha">Введите защитный код
        <input id="norden-feedback-captcha" type="text" name="captcha_word" autocomplete="off">
      </label>
    </div>
  <?php endif; ?>

  <button class="button button--dark" type="submit" name="submit" value="Y">Отправить сообщение <span>↗</span></button>
</form>
