<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Добавить новость');
global $USER;

if (!$USER->IsAuthorized()) {
    LocalRedirect('/personal/');
    exit;
}
if (!CModule::IncludeModule('iblock')) {
    ShowError('Модуль информационных блоков недоступен.');
    require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
    return;
}

$by = 'c_sort';
$order = 'asc';
$managerGroup = CGroup::GetList($by,$order,['STRING_ID'=>'norden_content_manager'])->Fetch();
$managerGroupId = $managerGroup ? (int)$managerGroup['ID'] : 0;
$userGroups = $USER->GetUserGroupArray();
$isManager = $USER->IsAdmin() || ($managerGroupId > 0 && in_array($managerGroupId,$userGroups,true));

if (!$isManager) {
    http_response_code(403);
}
$newsBlock = CIBlock::GetList([],['TYPE'=>'norden','CODE'=>'news','CHECK_PERMISSIONS'=>'N'])->Fetch();
$tagProperty = $newsBlock
    ? CIBlockProperty::GetList([],['IBLOCK_ID'=>(int)$newsBlock['ID'],'CODE'=>'TAG'])->Fetch()
    : false;
?>
<main class="page-main">
  <section class="container section news-submit-page">
    <div class="breadcrumbs"><a href="/">Главная</a><span>/</span><a href="/news/">Новости</a><span>/</span><b>Добавить материал</b></div>
    <div class="personal-intro">
      <p class="eyebrow">NORDEN EDITORIAL</p>
      <h1>Новая <em>история.</em></h1>
      <p>Добавьте материал и фотографии. После отправки публикация поступит на проверку администратору.</p>
    </div>

    <?php if (!$isManager): ?>
      <div class="notice" role="alert">У этой страницы есть доступ только у контент-менеджера NORDEN.</div>
    <?php elseif (!$newsBlock || !$tagProperty): ?>
      <div class="notice" role="alert">Инфоблок новостей ещё не подготовлен. Обратитесь к администратору сайта.</div>
    <?php else: ?>
      <div class="news-submit-form">
        <?php $APPLICATION->IncludeComponent(
          'bitrix:iblock.element.add.form',
          '',
          [
            'IBLOCK_TYPE'=>'norden',
            'IBLOCK_ID'=>(int)$newsBlock['ID'],
            'PROPERTY_CODES'=>[
              'NAME',
              'DATE_ACTIVE_FROM',
              'PREVIEW_TEXT',
              'PREVIEW_PICTURE',
              'DETAIL_TEXT',
              'DETAIL_PICTURE',
              (string)$tagProperty['ID'],
            ],
            'PROPERTY_CODES_REQUIRED'=>[
              'NAME',
              'DATE_ACTIVE_FROM',
              'PREVIEW_TEXT',
              'PREVIEW_PICTURE',
            ],
            'GROUPS'=>array_values(array_unique(array_filter([1,$managerGroupId]))),
            'STATUS_NEW'=>'N',
            'STATUS'=>'ANY',
            'LIST_URL'=>'/personal/',
            'ELEMENT_ASSOC'=>'CREATED_BY',
            'MAX_USER_ENTRIES'=>'100',
            'MAX_LEVELS'=>'1',
            'LEVEL_LAST'=>'Y',
            'USE_CAPTCHA'=>'Y',
            'USER_MESSAGE_ADD'=>'Спасибо. Материал отправлен и появится на сайте после проверки.',
            'USER_MESSAGE_EDIT'=>'Изменения сохранены.',
            'DEFAULT_INPUT_SIZE'=>'50',
            'RESIZE_IMAGES'=>'Y',
            'MAX_FILE_SIZE'=>'8388608',
            'PREVIEW_TEXT_USE_HTML_EDITOR'=>'N',
            'DETAIL_TEXT_USE_HTML_EDITOR'=>'N',
            'CUSTOM_TITLE_NAME'=>'Заголовок',
            'CUSTOM_TITLE_DATE_ACTIVE_FROM'=>'Дата публикации',
            'CUSTOM_TITLE_PREVIEW_TEXT'=>'Краткий анонс',
            'CUSTOM_TITLE_PREVIEW_PICTURE'=>'Обложка новости',
            'CUSTOM_TITLE_DETAIL_TEXT'=>'Полный текст',
            'CUSTOM_TITLE_DETAIL_PICTURE'=>'Фотография материала',
            'SEF_MODE'=>'N',
          ],
          false
        ); ?>
      </div>
    <?php endif; ?>
    <a class="text-link" href="/personal/">Вернуться в личный кабинет ↗</a>
  </section>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>
