<?php
use Bitrix\Main\Loader;

if (!defined('NORDEN_IBLOCK_TYPE')) define('NORDEN_IBLOCK_TYPE','norden');

function NordenGetIblockId(string $code): int
{
    if (!Loader::includeModule('iblock')) return 0;
    $row = CIBlock::GetList([],[
        'TYPE'=>NORDEN_IBLOCK_TYPE,
        'CODE'=>$code,
        'CHECK_PERMISSIONS'=>'N',
    ])->Fetch();
    return $row ? (int)$row['ID'] : 0;
}

function NordenExtractPrice($value)
{
    if (is_array($value)) {
        if (array_key_exists('VALUE',$value)) return NordenExtractPrice($value['VALUE']);
        foreach ($value as $item) {
            $found = NordenExtractPrice($item);
            if ($found !== null) return $found;
        }
        return null;
    }
    return is_numeric($value) ? (float)$value : null;
}

function NordenValidateProductPrice(&$fields): bool
{
    if (!Loader::includeModule('iblock')) return true;
    $iblockId = (int)($fields['IBLOCK_ID'] ?? 0);
    if (!$iblockId && !empty($fields['ID'])) {
        $element = CIBlockElement::GetByID((int)$fields['ID'])->GetNext();
        $iblockId = (int)($element['IBLOCK_ID'] ?? 0);
    }
    if (!$iblockId || $iblockId !== NordenGetIblockId('products')) return true;

    $price = isset($fields['PROPERTY_VALUES']['PRICE'])
        ? NordenExtractPrice($fields['PROPERTY_VALUES']['PRICE'])
        : null;

    if ($price === null && !empty($fields['ID'])) {
        $property = CIBlockElement::GetProperty($iblockId,(int)$fields['ID'],[],['CODE'=>'PRICE'])->Fetch();
        if ($property) $price = NordenExtractPrice($property['VALUE']);
    }

    if ($price !== null && $price < 0) {
        global $APPLICATION;
        if (is_object($APPLICATION)) $APPLICATION->ThrowException('Цена товара не может быть отрицательной.');
        return false;
    }
    return true;
}
AddEventHandler('iblock','OnBeforeIBlockElementAdd','NordenValidateProductPrice');
AddEventHandler('iblock','OnBeforeIBlockElementUpdate','NordenValidateProductPrice');

function NordenStoreFeedback($event, &$siteId, &$fields): void
{
    if ($event !== 'FEEDBACK_FORM' || !Loader::includeModule('iblock')) return;
    $iblockId = NordenGetIblockId('feedback');
    if (!$iblockId) return;

    $name = trim((string)($fields['AUTHOR'] ?? $fields['NAME'] ?? 'Гость'));
    $email = trim((string)($fields['AUTHOR_EMAIL'] ?? $fields['EMAIL'] ?? ''));
    $message = trim(strip_tags((string)($fields['TEXT'] ?? $fields['MESSAGE'] ?? '')));
    if ($message === '') return;

    $element = new CIBlockElement();
    $saved = $element->Add([
        'IBLOCK_ID'=>$iblockId,
        'ACTIVE'=>'Y',
        'NAME'=>'Обращение от '.mb_substr($name,0,120),
        'PREVIEW_TEXT'=>mb_substr($message,0,4000),
        'PROPERTY_VALUES'=>[
            'NAME'=>mb_substr($name,0,120),
            'EMAIL'=>mb_substr($email,0,255),
            'PHONE'=>mb_substr((string)($fields['PHONE'] ?? ''),0,40),
            'MESSAGE'=>mb_substr($message,0,4000),
            'SOURCE'=>'Форма сайта',
        ],
    ]);
    if (!$saved) AddMessage2Log('Не удалось сохранить обращение: '.$element->LAST_ERROR,'norden.feedback');
}
AddEventHandler('main','OnBeforeEventAdd','NordenStoreFeedback');

function NordenNotifyNewProduct(&$fields): void
{
    if (!Loader::includeModule('iblock')) return;
    if ((int)($fields['IBLOCK_ID'] ?? 0) !== NordenGetIblockId('products') || empty($fields['ID'])) return;

    $by = 'c_sort';
    $order = 'asc';
    $groupRow = CGroup::GetList($by,$order,['STRING_ID'=>'norden_content_manager'])->Fetch();
    if (!$groupRow) {
        AddMessage2Log('Не найдена группа контент-менеджеров для уведомления о товаре.','norden.mail');
        return;
    }
    $groupId = (int)$groupRow['ID'];
    $element = CIBlockElement::GetByID((int)$fields['ID'])->GetNext();
    if (!$element) return;

    $productUrl = '/catalog/'.rawurlencode((string)$element['CODE']).'/';
    $host = trim((string)COption::GetOptionString('main','server_name',''));
    if ($host !== '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'https://';
        $productUrl = $scheme.$host.$productUrl;
    }

    $byUser = 'id';
    $orderUser = 'asc';
    $users = CUser::GetList($byUser,$orderUser,['ACTIVE'=>'Y']);
    while ($user = $users->Fetch()) {
        $email = trim((string)($user['EMAIL'] ?? ''));
        if ($email === '' || !check_email($email)) continue;
        $groups = CUser::GetUserGroup((int)$user['ID']);
        if (!in_array($groupId,$groups,true) && !in_array((string)$groupId,$groups,true)) continue;

        CEvent::Send(
            'NORDEN_NEW_PRODUCT',
            defined('SITE_ID') ? SITE_ID : 's1',
            [
                'EMAIL_TO'=>$email,
                'PRODUCT_ID'=>(string)$element['ID'],
                'PRODUCT_NAME'=>(string)$element['NAME'],
                'PRODUCT_URL'=>$productUrl,
            ]
        );
    }
}
AddEventHandler('iblock','OnAfterIBlockElementAdd','NordenNotifyNewProduct');
