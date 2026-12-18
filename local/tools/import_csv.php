<?php
/**
 * Импорт товаров из CSV через CLI.
 * Первая строка — заголовки: code,name,price,stock,sku,category,description,image
 * Разделитель определяется автоматически: ; , или табуляция.
 * Пример: php local/tools/import_csv.php /home/USER/public_html/import/products.csv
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
    exit("Укажите доступный для чтения CSV-файл.\n");
}
$handle = fopen($file, 'rb');
if (!$handle) {
    exit("Не удалось открыть CSV-файл.\n");
}
$firstLine = fgets($handle);
if ($firstLine === false) {
    fclose($handle);
    exit("CSV-файл пуст.\n");
}
$firstLine = preg_replace('/^\\xEF\\xBB\\xBF/', '', $firstLine);
$delimiters = [';' => substr_count($firstLine, ';'), ',' => substr_count($firstLine, ','), "\t" => substr_count($firstLine, "\t")];
arsort($delimiters);
$delimiter = (string)array_key_first($delimiters);
rewind($handle);
$headers = fgetcsv($handle, 0, $delimiter, '"', '\\\\');
if (!$headers) {
    fclose($handle);
    exit("Не удалось прочитать заголовки CSV.\n");
}
$headers[0] = preg_replace('/^\\xEF\\xBB\\xBF/', '', (string)$headers[0]);
$headers = array_map(static function ($value) {
    return strtolower(trim((string)$value));
}, $headers);

$aliases = [
    'код' => 'code', 'символьный код' => 'code',
    'название' => 'name', 'наименование' => 'name',
    'цена' => 'price',
    'наличие' => 'stock', 'остаток' => 'stock',
    'артикул' => 'sku',
    'категория' => 'category', 'раздел' => 'category',
    'описание' => 'description',
    'изображение' => 'image', 'фото' => 'image', 'картинка' => 'image',
];
$headers = array_map(static function ($value) use ($aliases) {
    return $aliases[$value] ?? $value;
}, $headers);

$block = CIBlock::GetList([], ['TYPE' => 'norden', 'CODE' => 'products', 'CHECK_PERMISSIONS' => 'N'])->Fetch();
if (!$block) {
    fclose($handle);
    exit("Не найден инфоблок products. Сначала подготовьте структуру сайта.\n");
}

$added = 0;
$updated = 0;
$errors = 0;
$line = 1;
while (($values = fgetcsv($handle, 0, $delimiter, '"', '\\\\')) !== false) {
    $line++;
    if ($values === [null] || count(array_filter($values, static fn($v) => trim((string)$v) !== '')) === 0) {
        continue;
    }
    $data = [];
    foreach ($headers as $index => $key) {
        if ($key !== '') {
            $data[$key] = $values[$index] ?? '';
        }
    }
    try {
        $status = NordenImportSaveProduct((int)$block['ID'], $data, $_SERVER['DOCUMENT_ROOT']);
        $status === 'added' ? $added++ : $updated++;
    } catch (Throwable $error) {
        $errors++;
        AddMessage2Log("CSV line {$line}: " . $error->getMessage(), 'norden.csv');
    }
}
fclose($handle);

echo "Импорт завершён. Добавлено: {$added}; обновлено: {$updated}; ошибок: {$errors}\n";
