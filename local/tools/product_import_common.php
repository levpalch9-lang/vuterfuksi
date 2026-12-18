<?php
/**
 * Общие функции импорта NORDEN.
 * Принимает только проверенные поля, находит раздел по названию/коду и обновляет дубли по CODE.
 */
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit("Bitrix bootstrap is required.\n");
}

function NordenImportSlug(string $value): string
{
    $value = trim($value);
    if (class_exists('CUtil')) {
        $translit = CUtil::translit($value, 'ru', ['replace_space' => '-', 'replace_other' => '-', 'change_case' => 'L']);
        if ($translit !== '') {
            return trim(preg_replace('/-+/', '-', $translit), '-');
        }
    }
    return trim(preg_replace('/[^a-z0-9-]+/i', '-', strtolower($value)), '-');
}

function NordenImportSectionId(int $iblockId, string $category): int
{
    $category = trim($category);
    if ($category === '') {
        return 0;
    }

    $byCode = strtolower(NordenImportSlug($category));
    $result = CIBlockSection::GetList([], ['IBLOCK_ID' => $iblockId, '=CODE' => $byCode], false, ['ID'])->Fetch();
    if ($result) {
        return (int)$result['ID'];
    }

    $result = CIBlockSection::GetList([], ['IBLOCK_ID' => $iblockId, '=NAME' => $category], false, ['ID'])->Fetch();
    if ($result) {
        return (int)$result['ID'];
    }

    if (preg_match('/^category-([1-5])$/', $byCode)) {
        $result = CIBlockSection::GetList([], ['IBLOCK_ID' => $iblockId, '=CODE' => $byCode], false, ['ID'])->Fetch();
        if ($result) {
            return (int)$result['ID'];
        }
    }

    AddMessage2Log('Не найден раздел каталога для категории: ' . $category, 'norden.import');
    return 0;
}

function NordenImportImage(string $source, string $documentRoot): array
{
    $source = trim($source);
    if ($source === '') {
        return ['', null];
    }

    if (filter_var($source, FILTER_VALIDATE_URL)) {
        $scheme = strtolower((string)parse_url($source, PHP_URL_SCHEME));
        if ($scheme !== 'https') {
            throw new RuntimeException('Для внешнего изображения допускается только HTTPS.');
        }
        return [$source, null];
    }

    $root = realpath($documentRoot);
    if (!$root) {
        throw new RuntimeException('Не удалось определить корень сайта.');
    }
    $candidate = $source;
    if ($candidate[0] === '/') {
        $candidate = $root . DIRECTORY_SEPARATOR . ltrim($candidate, '/');
    } elseif (!preg_match('/^[A-Za-z]:[\\\\\/]/', $candidate)) {
        $candidate = $root . DIRECTORY_SEPARATOR . $candidate;
    }
    $path = realpath($candidate);
    if (!$path || strpos($path, $root . DIRECTORY_SEPARATOR) !== 0 || !is_file($path) || !is_readable($path)) {
        throw new RuntimeException('Файл изображения должен находиться внутри корня сайта или /upload/.');
    }
    if (filesize($path) > 8 * 1024 * 1024) {
        throw new RuntimeException('Размер изображения превышает 8 МБ.');
    }

    return ['', CFile::MakeFileArray($path)];
}

function NordenImportSaveProduct(int $iblockId, array $data, string $documentRoot): string
{
    $name = trim((string)($data['name'] ?? ''));
    $rawCode = trim((string)($data['code'] ?? ''));
    $code = NordenImportSlug($rawCode !== '' ? $rawCode : $name);
    $rawPrice = str_replace(',', '.', trim((string)($data['price'] ?? '')));
    $stockText = trim((string)($data['stock'] ?? '0'));
    $category = trim((string)($data['category'] ?? ''));
    $description = trim((string)($data['description'] ?? ''));
    $sku = trim((string)($data['sku'] ?? ''));
    $imageSource = trim((string)($data['image'] ?? ''));

    if ($name === '' || $code === '' || $rawPrice === '' || !is_numeric($rawPrice) || (float)$rawPrice < 0) {
        throw new RuntimeException('Обязательные поля name, code и корректная неотрицательная price не заполнены.');
    }
    if ($stockText !== '' && !preg_match('/^\\d+$/', $stockText)) {
        throw new RuntimeException('Поле stock должно быть целым неотрицательным числом.');
    }
    [$imageUrl, $photoFile] = NordenImportImage($imageSource, $documentRoot);

    $properties = [
        'PRICE' => (float)$rawPrice,
        'STOCK' => $stockText === '' ? 0 : (int)$stockText,
        'SKU' => $sku,
        'CATEGORY' => $category,
        'IMAGE_URL' => $imageUrl,
    ];
    if ($photoFile) {
        $properties['PHOTO'] = $photoFile;
    }

    $fields = [
        'IBLOCK_ID' => $iblockId,
        'ACTIVE' => 'Y',
        'NAME' => $name,
        'CODE' => $code,
        'PREVIEW_TEXT' => $description,
        'DETAIL_TEXT' => $description,
        'PROPERTY_VALUES' => $properties,
    ];
    $sectionId = NordenImportSectionId($iblockId, $category);
    if ($sectionId > 0) {
        $fields['IBLOCK_SECTION_ID'] = $sectionId;
    }

    $existing = CIBlockElement::GetList([], ['IBLOCK_ID' => $iblockId, '=CODE' => $code], false, false, ['ID'])->Fetch();
    $element = new CIBlockElement();
    if ($existing) {
        if (!$element->Update((int)$existing['ID'], $fields)) {
            throw new RuntimeException('Ошибка обновления ' . $code . ': ' . $element->LAST_ERROR);
        }
        return 'updated';
    }

    $id = $element->Add($fields);
    if (!$id) {
        throw new RuntimeException('Ошибка добавления ' . $code . ': ' . $element->LAST_ERROR);
    }
    return 'added';
}
