<?php
/**
 * Read-only JSON endpoint: latest three public news entries.
 * Use from Postman: GET /api/news/
 */
define('NO_KEEP_STATISTIC',true);
define('NOT_CHECK_PERMISSIONS',true);
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=300');

if (!CModule::IncludeModule('iblock')) {
    http_response_code(503);
    echo json_encode(['error'=>'iblock_module_unavailable'],JSON_UNESCAPED_UNICODE);
    exit;
}
$block = CIBlock::GetList([],['TYPE'=>'norden','CODE'=>'news','CHECK_PERMISSIONS'=>'N'])->Fetch();
if (!$block) {
    http_response_code(503);
    echo json_encode(['error'=>'news_infoblock_not_configured'],JSON_UNESCAPED_UNICODE);
    exit;
}

$items = [];
$query = CIBlockElement::GetList(
    ['ACTIVE_FROM'=>'DESC','ID'=>'DESC'],
    ['IBLOCK_ID'=>(int)$block['ID'],'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y'],
    false,
    ['nTopCount'=>3],
    ['ID','NAME','CODE','PREVIEW_TEXT','PREVIEW_PICTURE','ACTIVE_FROM','PROPERTY_PHOTO','PROPERTY_IMAGE_URL']
);
while ($item = $query->GetNext()) {
    $image = '';
    if (!empty($item['PREVIEW_PICTURE'])) {
        $image = CFile::GetPath((int)$item['PREVIEW_PICTURE']);
    }
    if ($image === '' && !empty($item['PROPERTY_PHOTO_VALUE'])) {
        $photoId = is_array($item['PROPERTY_PHOTO_VALUE']) ? reset($item['PROPERTY_PHOTO_VALUE']) : $item['PROPERTY_PHOTO_VALUE'];
        if (is_numeric($photoId) && (int)$photoId > 0) $image = CFile::GetPath((int)$photoId);
    }
    if ($image === '') $image = (string)($item['PROPERTY_IMAGE_URL_VALUE'] ?? '');
    $items[] = [
        'id'=>(int)$item['ID'],
        'title'=>(string)$item['NAME'],
        'code'=>(string)$item['CODE'],
        'date'=>(string)$item['ACTIVE_FROM'],
        'preview'=>trim(strip_tags((string)$item['PREVIEW_TEXT'])),
        'image'=>$image,
        'url'=>'/news/'.rawurlencode((string)$item['CODE']).'/',
    ];
}

echo json_encode([
    'success'=>true,
    'count'=>count($items),
    'items'=>$items,
],JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
