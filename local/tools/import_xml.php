<?php
/**
 * Импорт XML через CLI. Дубли обновляются по символьному коду (CODE).
 * Пример: php local/tools/import_xml.php /home/USER/public_html/import/products.xml
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Запуск только через CLI.'); }
$_SERVER['DOCUMENT_ROOT']=realpath(__DIR__.'/../../');
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
if (!CModule::IncludeModule('iblock')) exit("Не подключён модуль iblock\n");
$file=$argv[1] ?? '';
if (!$file || !is_file($file)) exit("Укажите путь к XML-файлу.\n");
libxml_use_internal_errors(true);
$xml=simplexml_load_file($file,'SimpleXMLElement',LIBXML_NONET | LIBXML_NOBLANKS);
if (!$xml) exit("Не удалось разобрать XML\n");
$block=CIBlock::GetList([],['TYPE'=>'norden','CODE'=>'products','CHECK_PERMISSIONS'=>'N'])->Fetch();
if (!$block) exit("Не найден инфоблок products. Сначала запустите установщик.\n");
$iblockId=(int)$block['ID']; $added=0; $updated=0; $errors=0;
foreach($xml->product as $product) {
  $code=preg_replace('/[^a-z0-9\-]+/','-',strtolower(trim((string)$product->code)));
  $name=trim((string)$product->name); $price=(float)$product->price;
  if (!$code || !$name || $price<0) { $errors++; continue; }
  $fields=['IBLOCK_ID'=>$iblockId,'ACTIVE'=>'Y','NAME'=>$name,'CODE'=>$code,'PREVIEW_TEXT'=>trim((string)$product->description),'DETAIL_TEXT'=>trim((string)$product->description),'PROPERTY_VALUES'=>['PRICE'=>$price,'STOCK'=>(int)$product->stock,'SKU'=>trim((string)$product->sku),'CATEGORY'=>trim((string)$product->category),'IMAGE_URL'=>trim((string)$product->image)]];
  $existing=CIBlockElement::GetList([],['IBLOCK_ID'=>$iblockId,'=CODE'=>$code],false,false,['ID'])->Fetch();
  $element=new CIBlockElement();
  if ($existing) { if ($element->Update((int)$existing['ID'],$fields)) $updated++; else { $errors++; AddMessage2Log('XML import update failed '.$code.': '.$element->LAST_ERROR,'norden'); } }
  else { if ($element->Add($fields)) $added++; else { $errors++; AddMessage2Log('XML import add failed '.$code.': '.$element->LAST_ERROR,'norden'); } }
}
echo "Импорт завершён. Добавлено: $added; обновлено: $updated; ошибок: $errors\n";