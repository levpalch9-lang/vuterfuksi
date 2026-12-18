<?php
/**
 * Импорт товаров из XML через CLI.
 * Файл XML не должен содержать исполняемый код. Внешние изображения — только HTTPS.
 * Пример запуска: php local/tools/import_xml.php /home/USER/public_html/import/products.xml
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Запуск разрешён только через CLI.\n");
}
$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../');
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

if (!CModule::IncludeModule('iblock')) {
    exit("Не подключён модуль iblock.\n");
}
require __DIR__ . '/product_import_common.php';

$file = $argv[1] ?? '';
if ($file === '' || !is_file($file) || !is_readable($file)) {
    exit("Укажите доступный для чтения XML-файл.\n");
}
if (!function_exists('simplexml_load_file')) {
    exit("На сервере не включено расширение SimpleXML.\n");
}

libxml_use_internal_errors(true);
$xml = simplexml_load_file($file, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOBLANKS);
if (!$xml) {
    foreach (libxml_get_errors() as $error) {
        AddMessage2Log(trim($error->message), 'norden.xml');
    }
    exit("XML повреждён или имеет неверный формат. Подробности записаны в журнал.\n");
}

$block = CIBlock::GetList([], ['TYPE' => 'norden', 'CODE' => 'products', 'CHECK_PERMISSIONS' => 'N'])->Fetch();
if (!$block) {
    exit("Не найден инфоблок products. Сначала подготовьте структуру сайта.\n");
}

$added = 0;
$updated = 0;
$errors = 0;
foreach ($xml->product as $product) {
    $data = [
        'code' => (string)$product->code,
        'name' => (string)$product->name,
        'price' => (string)$product->price,
        'stock' => (string)$product->stock,
        'sku' => (string)$product->sku,
        'category' => (string)$product->category,
        'description' => (string)$product->description,
        'image' => (string)$product->image,
    ];
    try {
        $status = NordenImportSaveProduct((int)$block['ID'], $data, $_SERVER['DOCUMENT_ROOT']);
        $status === 'added' ? $added++ : $updated++;
    } catch (Throwable $error) {
        $errors++;
        AddMessage2Log('XML import: ' . $error->getMessage(), 'norden.xml');
    }
}

echo "Импорт завершён. Добавлено: {$added}; обновлено: {$updated}; ошибок: {$errors}\n";
