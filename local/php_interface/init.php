<?php
use Bitrix\Main\Loader;

if (!defined('NORDEN_IBLOCK_TYPE')) define('NORDEN_IBLOCK_TYPE', 'norden');

function NordenGetIblockId(string $code): int {
    if (!Loader::includeModule('iblock')) return 0;
    $row = CIBlock::GetList([], ['TYPE'=>NORDEN_IBLOCK_TYPE,'CODE'=>$code,'CHECK_PERMISSIONS'=>'N'])->Fetch();
    return $row ? (int)$row['ID'] : 0;
}
function NordenExtractPrice($value) {
    if (is_array($value)) {
        if (array_key_exists('VALUE',$value)) return NordenExtractPrice($value['VALUE']);
        foreach ($value as $item) { $found = NordenExtractPrice($item); if ($found !== null) return $found; }
        return null;
    }
    return is_numeric($value) ? (float)$value : null;
}
function NordenValidateProductPrice(&$fields): bool {
    if (!Loader::includeModule('iblock')) return true;
    $iblockId = (int)($fields['IBLOCK_ID'] ?? 0);
    if (!$iblockId && !empty($fields['ID'])) {
        $element = CIBlockElement::GetByID((int)$fields['ID'])->GetNext();
        $iblockId = (int)($element['IBLOCK_ID'] ?? 0);
    }
    if (!$iblockId || $iblockId !== NordenGetIblockId('products')) return true;
    $price = isset($fields['PROPERTY_VALUES']['PRICE']) ? NordenExtractPrice($fields['PROPERTY_VALUES']['PRICE']) : null;
    if ($price === null && !empty($fields['ID'])) {
        $prop = CIBlockElement::GetProperty($iblockId,(int)$fields['ID'],[],['CODE'=>'PRICE'])->Fetch();
        if ($prop) $price = NordenExtractPrice($prop['VALUE']);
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

function NordenStoreFeedback($event, &$siteId, &$fields): void {
    if ($event !== 'FEEDBACK_FORM' || !Loader::includeModule('iblock')) return;
    $iblockId = NordenGetIblockId('feedback');
    if (!$iblockId) return;
    $name = trim((string)($fields['AUTHOR'] ?? $fields['NAME'] ?? 'Гость'));
    $email = trim((string)($fields['AUTHOR_EMAIL'] ?? $fields['EMAIL'] ?? ''));
    $message = trim((string)($fields['TEXT'] ?? $fields['MESSAGE'] ?? ''));
    if ($message === '') return;
    $element = new CIBlockElement();
    $element->Add(['IBLOCK_ID'=>$iblockId,'ACTIVE'=>'Y','NAME'=>'Обращение от '.$name,'PREVIEW_TEXT'=>$message,'PROPERTY_VALUES'=>['NAME'=>$name,'EMAIL'=>$email,'PHONE'=>(string)($fields['PHONE'] ?? ''),'MESSAGE'=>$message,'SOURCE'=>'Форма сайта']]);
}
AddEventHandler('main','OnBeforeEventAdd','NordenStoreFeedback');

function NordenNotifyNewProduct(&$fields): void {
    if (!Loader::includeModule('iblock')) return;
    if ((int)($fields['IBLOCK_ID'] ?? 0) !== NordenGetIblockId('products') || empty($fields['ID'])) return;
    $element = CIBlockElement::GetByID((int)$fields['ID'])->GetNext();
    if ($element) CEvent::Send('NORDEN_NEW_PRODUCT',defined('SITE_ID') ? SITE_ID : 's1',['ID'=>(string)$element['ID'],'NAME'=>(string)$element['NAME'],'CODE'=>(string)$element['CODE']]);
}
AddEventHandler('iblock','OnAfterIBlockElementAdd','NordenNotifyNewProduct');
