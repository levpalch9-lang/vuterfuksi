<?php
/**
 * Первичная структура NORDEN для 1С-Битрикс.
 * Создаёт только тип и инфоблоки, свойства и пустые разделы каталога.
 * Не создаёт товары, новости, заказы, заявки или пользователей.
 * Запускать один раз из браузера под администратором, затем удалить файл.
 */
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

global $USER;
if (!$USER || !$USER->IsAdmin()) {
    http_response_code(403);
    exit('Доступ разрешён только администратору.');
}
if (!CModule::IncludeModule('iblock')) {
    http_response_code(500);
    exit('Модуль «Информационные блоки» не установлен.');
}

function nordenEnsureBlock(string $code, string $name): int {
    $row = CIBlock::GetList([], ['TYPE' => 'norden', 'CODE' => $code, 'CHECK_PERMISSIONS' => 'N'])->Fetch();
    if ($row) return (int)$row['ID'];

    $block = new CIBlock();
    $id = $block->Add([
        'ACTIVE' => 'Y',
        'NAME' => $name,
        'CODE' => $code,
        'IBLOCK_TYPE_ID' => 'norden',
        'SITE_ID' => [SITE_ID],
        'SORT' => 100,
        'GROUP_ID' => [1 => 'X', 2 => 'R'],
        'INDEX_ELEMENT' => 'Y',
        'INDEX_SECTION' => 'Y',
    ]);
    if (!$id) throw new RuntimeException($block->LAST_ERROR ?: 'Не удалось создать инфоблок '.$code);
    return (int)$id;
}

function nordenEnsureProperty(int $iblockId, string $code, string $name, string $type): void {
    if (CIBlockProperty::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => $code])->Fetch()) return;
    $property = new CIBlockProperty();
    $id = $property->Add([
        'IBLOCK_ID' => $iblockId,
        'NAME' => $name,
        'CODE' => $code,
        'ACTIVE' => 'Y',
        'SORT' => 100,
        'PROPERTY_TYPE' => $type,
        'MULTIPLE' => 'N',
        'IS_REQUIRED' => 'N',
    ]);
    if (!$id) throw new RuntimeException($property->LAST_ERROR ?: 'Не удалось создать свойство '.$code);
}

try {
    if (!CIBlockType::GetByID('norden')->Fetch()) {
        $type = new CIBlockType();
        if (!$type->Add([
            'ID' => 'norden',
            'SECTIONS' => 'Y',
            'IN_RSS' => 'N',
            'SORT' => 100,
            'LANG' => ['ru' => ['NAME' => 'NORDEN', 'SECTION_NAME' => 'Разделы', 'ELEMENT_NAME' => 'Записи']],
        ])) throw new RuntimeException($type->LAST_ERROR ?: 'Не удалось создать тип инфоблоков.');
    }

    $products = nordenEnsureBlock('products', 'Каталог товаров');
    $news = nordenEnsureBlock('news', 'Новости и статьи');
    $orders = nordenEnsureBlock('orders', 'Заказы');
    $feedback = nordenEnsureBlock('feedback', 'Обращения');

    foreach ([['PRICE','Цена','N'],['STOCK','Наличие','N'],['SKU','Артикул','S'],['CATEGORY','Категория','S'],['PHOTO','Фотография','F']] as $p) {
        nordenEnsureProperty($products, $p[0], $p[1], $p[2]);
    }
    foreach ([['TAG','Тема','S']] as $p) nordenEnsureProperty($news, $p[0], $p[1], $p[2]);
    foreach ([['USER_ID','Пользователь','N'],['STATUS','Статус','S'],['TOTAL','Сумма','N'],['ITEMS','Состав заказа','S']] as $p) {
        nordenEnsureProperty($orders, $p[0], $p[1], $p[2]);
    }
    foreach ([['NAME','Имя','S'],['EMAIL','E-mail','S'],['PHONE','Телефон','S'],['MESSAGE','Сообщение','S']] as $p) {
        nordenEnsureProperty($feedback, $p[0], $p[1], $p[2]);
    }

    $sectionNames = ['Рюкзаки', 'Палатки', 'Туристическая обувь', 'Кемпинг и кухня', 'Аксессуары'];
    foreach ($sectionNames as $index => $name) {
        $code = 'category-'.($index + 1);
        $existing = CIBlockSection::GetList([], ['IBLOCK_ID' => $products, '=CODE' => $code], false, ['ID'])->Fetch();
        if ($existing) continue;
        $section = new CIBlockSection();
        $id = $section->Add([
            'IBLOCK_ID' => $products,
            'NAME' => $name,
            'CODE' => $code,
            'ACTIVE' => 'Y',
            'SORT' => ($index + 1) * 100,
        ]);
        if (!$id) throw new RuntimeException($section->LAST_ERROR ?: 'Не удалось создать раздел '.$name);
    }

    $site = new CSite();
    $siteRow = CSite::GetByID(SITE_ID)->Fetch();
    if ($siteRow && ($siteRow['SITE_NAME'] ?? '') !== 'NORDEN') {
        $site->Update(SITE_ID, ['SITE_NAME' => 'NORDEN', 'TEMPLATE' => [['CONDITION' => '', 'SORT' => 1, 'TEMPLATE' => 'norden']]]);
    }

    echo '<main style="max-width:760px;margin:48px auto;padding:32px;font:16px/1.6 Arial,sans-serif;background:#f3f2ec;color:#202923">';
    echo '<h1>Структура NORDEN готова</h1>';
    echo '<p>Созданы или проверены 4 инфоблока, свойства и 5 пустых разделов каталога.</p>';
    echo '<p><strong>Товары, новости, заказы и пользователи не добавлялись.</strong> Сайт готов к наполнению реальным содержимым через административную панель.</p>';
    echo '<p><a href="/">Открыть сайт</a> · <a href="/bitrix/admin/iblock_admin.php?lang=ru">Управление инфоблоками</a></p>';
    echo '<p style="color:#9a4f30">После проверки удалите файл /local/tools/setup_structure.php.</p></main>';
} catch (Throwable $error) {
    AddMessage2Log($error->getMessage(), 'norden.structure');
    http_response_code(500);
    echo '<h2>Не удалось подготовить структуру</h2><pre>'.htmlspecialcharsbx($error->getMessage()).'</pre>';
}
