<?php
/**
 * Первичная структура NORDEN для 1С-Битрикс.
 * Создаёт тип и пустые инфоблоки, свойства, категории, группу контент-менеджеров и почтовые шаблоны.
 * Не создаёт товары, новости, заказы, заявки или пользователей.
 * Запустить один раз из браузера под администратором и сразу удалить файл.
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

function nordenEnsureBlock(string $code, string $name): int
{
    $row = CIBlock::GetList([], ['TYPE'=>'norden','CODE'=>$code,'CHECK_PERMISSIONS'=>'N'])->Fetch();
    if ($row) return (int)$row['ID'];

    $block = new CIBlock();
    $id = $block->Add([
        'ACTIVE'=>'Y',
        'NAME'=>$name,
        'CODE'=>$code,
        'IBLOCK_TYPE_ID'=>'norden',
        'SITE_ID'=>[SITE_ID],
        'SORT'=>100,
        'GROUP_ID'=>[1=>'X',2=>'R'],
        'INDEX_ELEMENT'=>'Y',
        'INDEX_SECTION'=>'Y',
    ]);
    if (!$id) throw new RuntimeException($block->LAST_ERROR ?: 'Не удалось создать инфоблок '.$code);
    return (int)$id;
}

function nordenEnsureProperty(int $iblockId, string $code, string $name, string $type, ?int $linkIblockId = null): int
{
    $row = CIBlockProperty::GetList([], ['IBLOCK_ID'=>$iblockId,'CODE'=>$code])->Fetch();
    if ($row) {
        if ($type === 'E' && $linkIblockId > 0 && (int)($row['LINK_IBLOCK_ID'] ?? 0) !== $linkIblockId) {
            $property = new CIBlockProperty();
            if (!$property->Update((int)$row['ID'], ['LINK_IBLOCK_ID'=>$linkIblockId])) {
                throw new RuntimeException($property->LAST_ERROR ?: 'Не удалось настроить привязку свойства '.$code);
            }
        }
        return (int)$row['ID'];
    }

    $property = new CIBlockProperty();
    $id = $property->Add([
        'IBLOCK_ID'=>$iblockId,
        'NAME'=>$name,
        'CODE'=>$code,
        'ACTIVE'=>'Y',
        'SORT'=>100,
        'PROPERTY_TYPE'=>$type,
        'MULTIPLE'=>'N',
        'IS_REQUIRED'=>'N',
    ] + ($type === 'E' && $linkIblockId > 0 ? ['LINK_IBLOCK_ID'=>$linkIblockId] : []));
    if (!$id) throw new RuntimeException($property->LAST_ERROR ?: 'Не удалось создать свойство '.$code);
    return (int)$id;
}

function nordenEnsureGroup(): int
{
    $by = 'c_sort';
    $order = 'asc';
    $groups = CGroup::GetList($by, $order, ['STRING_ID'=>'norden_content_manager']);
    if ($group = $groups->Fetch()) return (int)$group['ID'];

    $group = new CGroup();
    $id = $group->Add([
        'ACTIVE'=>'Y',
        'C_SORT'=>100,
        'NAME'=>'Контент-менеджер NORDEN',
        'DESCRIPTION'=>'Добавление и редактирование новостей сайта. Без доступа к настройкам модулей.',
        'STRING_ID'=>'norden_content_manager',
    ]);
    if (!$id) throw new RuntimeException($group->LAST_ERROR ?: 'Не удалось создать группу контент-менеджеров.');
    return (int)$id;
}

function nordenEnsureEventType(string $eventName, string $name, string $description): void
{
    $existing = CEventType::GetByID($eventName,'ru')->Fetch();
    if ($existing) return;

    $event = new CEventType();
    if (!$event->Add([
        'LID'=>'ru',
        'EVENT_NAME'=>$eventName,
        'EVENT_TYPE'=>'email',
        'NAME'=>$name,
        'DESCRIPTION'=>$description,
    ])) {
        throw new RuntimeException($event->LAST_ERROR ?: 'Не удалось создать почтовое событие '.$eventName);
    }
}

function nordenEnsureMailTemplate(string $eventName, string $subject, string $message): int
{
    $by = 'id';
    $order = 'asc';
    $existingTemplates = CEventMessage::GetList($by,$order,['TYPE_ID'=>$eventName,'SITE_ID'=>[SITE_ID]]);
    while ($existing = $existingTemplates->Fetch()) {
        if ((string)$existing['SUBJECT'] === $subject) return (int)$existing['ID'];
    }

    $template = new CEventMessage();
    $id = $template->Add([
        'ACTIVE'=>'Y',
        'EVENT_NAME'=>$eventName,
        'LID'=>[SITE_ID],
        'EMAIL_FROM'=>'#DEFAULT_EMAIL_FROM#',
        'EMAIL_TO'=>'#EMAIL_TO#',
        'SUBJECT'=>$subject,
        'BODY_TYPE'=>'text',
        'MESSAGE'=>$message,
    ]);
    if (!$id) {
        throw new RuntimeException($template->LAST_ERROR ?: 'Не удалось создать почтовый шаблон '.$eventName);
    }
    return (int)$id;
}

function nordenReplaceMailTemplate(string $eventName, string $subject, string $message): int
{
    $by = 'id';
    $order = 'asc';
    $templates = CEventMessage::GetList($by,$order,['TYPE_ID'=>$eventName,'SITE_ID'=>[SITE_ID]]);
    $templateId = 0;
    while ($existing = $templates->Fetch()) {
        if ($templateId === 0) {
            $templateId = (int)$existing['ID'];
        } else {
            $duplicate = new CEventMessage();
            if (!$duplicate->Update((int)$existing['ID'], ['ACTIVE'=>'N'])) {
                throw new RuntimeException($duplicate->LAST_ERROR ?: 'Не удалось отключить лишний шаблон '.$eventName);
            }
        }
    }

    $fields = [
        'ACTIVE'=>'Y',
        'EVENT_NAME'=>$eventName,
        'LID'=>[SITE_ID],
        'EMAIL_FROM'=>'#DEFAULT_EMAIL_FROM#',
        'EMAIL_TO'=>'#EMAIL#',
        'SUBJECT'=>$subject,
        'BODY_TYPE'=>'text',
        'MESSAGE'=>$message,
    ];

    $template = new CEventMessage();
    if ($templateId > 0) {
        if (!$template->Update($templateId,$fields)) {
            throw new RuntimeException($template->LAST_ERROR ?: 'Не удалось обновить шаблон '.$eventName);
        }
        return $templateId;
    }

    $id = $template->Add($fields);
    if (!$id) {
        throw new RuntimeException($template->LAST_ERROR ?: 'Не удалось создать шаблон '.$eventName);
    }
    return (int)$id;
}

try {
    if (!CIBlockType::GetByID('norden')->Fetch()) {
        $type = new CIBlockType();
        if (!$type->Add([
            'ID'=>'norden',
            'SECTIONS'=>'Y',
            'IN_RSS'=>'N',
            'SORT'=>100,
            'LANG'=>['ru'=>['NAME'=>'NORDEN','SECTION_NAME'=>'Разделы','ELEMENT_NAME'=>'Записи']],
        ])) {
            throw new RuntimeException($type->LAST_ERROR ?: 'Не удалось создать тип инфоблоков.');
        }
    }

    $products = nordenEnsureBlock('products','Каталог товаров');
    $news = nordenEnsureBlock('news','Новости и статьи');
    $orders = nordenEnsureBlock('orders','Заказы');
    $feedback = nordenEnsureBlock('feedback','Обращения');
    $about = nordenEnsureBlock('about','Материалы о компании');

    foreach ([
        ['PRICE','Цена','N'],
        ['STOCK','Наличие','N'],
        ['SKU','Артикул','S'],
        ['CATEGORY','Категория (название раздела)','S'],
        ['PHOTO','Изображение','F'],
        ['IMAGE_URL','Внешняя ссылка на изображение','S'],
        ['AVAILABILITY','Статус наличия','L'],
    ] as $property) {
        nordenEnsureProperty($products,$property[0],$property[1],$property[2]);
    }
    nordenEnsureProperty($products,'RELATED','Связанные товары','E',$products);
    $availabilityId = nordenEnsureProperty($products,'AVAILABILITY','Статус наличия','L');
    if (!CIBlockPropertyEnum::GetList(['SORT'=>'ASC'],['PROPERTY_ID'=>$availabilityId])->Fetch()) {
        $enum = new CIBlockPropertyEnum();
        foreach (['В наличии','Под заказ','Нет в наличии'] as $index => $value) {
            if (!$enum->Add(['PROPERTY_ID'=>$availabilityId,'VALUE'=>$value,'DEF'=>$index===0?'Y':'N','SORT'=>($index+1)*100])) {
                throw new RuntimeException('Не удалось создать значения свойства «Статус наличия».');
            }
        }
    }

    nordenEnsureProperty($news,'TAG','Тема','S');
    nordenEnsureProperty($orders,'PRODUCT_ID','Товар','E',$products);
    foreach ([
        ['USER_ID','Пользователь','N'],
        ['STATUS','Статус','S'],
        ['TOTAL','Сумма','N'],
        ['PRODUCT_NAME','Название товара','S'],
        ['QUANTITY','Количество','N'],
        ['UNIT_PRICE','Цена за единицу','N'],
        ['COMMENT','Комментарий к заказу','S'],
    ] as $property) {
        nordenEnsureProperty($orders,$property[0],$property[1],$property[2]);
    }
    foreach ([
        ['NAME','Имя','S'],
        ['EMAIL','E-mail','S'],
        ['PHONE','Телефон','S'],
        ['MESSAGE','Сообщение','S'],
        ['SOURCE','Источник','S'],
    ] as $property) {
        nordenEnsureProperty($feedback,$property[0],$property[1],$property[2]);
    }
    nordenEnsureProperty($about,'TITLE','Заголовок','S');
    nordenEnsureProperty($about,'PHOTO','Изображение','F');

    $sectionNames = ['Рюкзаки','Палатки','Туристическая обувь','Кемпинг и кухня','Аксессуары'];
    foreach ($sectionNames as $index => $name) {
        $code = 'category-'.($index+1);
        $existing = CIBlockSection::GetList([],['IBLOCK_ID'=>$products,'=CODE'=>$code],false,['ID'])->Fetch();
        if ($existing) continue;
        $section = new CIBlockSection();
        $id = $section->Add([
            'IBLOCK_ID'=>$products,
            'NAME'=>$name,
            'CODE'=>$code,
            'ACTIVE'=>'Y',
            'SORT'=>($index+1)*100,
        ]);
        if (!$id) throw new RuntimeException($section->LAST_ERROR ?: 'Не удалось создать раздел '.$name);
    }

    $managerGroupId = nordenEnsureGroup();
    CIBlock::SetPermission($news,[
        1=>'X',
        2=>'R',
        $managerGroupId=>'W',
    ]);

    // Заказы доступны на добавление из кабинета, но не доступны для общего чтения.
    CIBlock::SetPermission($orders,[1=>'X',3=>'E']);
    // Гость может отправить форму, но не может просматривать сохранённые обращения.
    CIBlock::SetPermission($feedback,[1=>'X',2=>'E']);
    CIBlock::SetPermission($about,[1=>'X',2=>'R']);

    nordenEnsureEventType(
        'NORDEN_NEW_PRODUCT',
        'Добавлен товар NORDEN',
        "#EMAIL_TO# — адрес получателя\n#PRODUCT_ID# — ID товара\n#PRODUCT_NAME# — название товара\n#PRODUCT_URL# — ссылка на товар"
    );
    nordenEnsureMailTemplate(
        'NORDEN_NEW_PRODUCT',
        'NORDEN: добавлен новый товар — #PRODUCT_NAME#',
        "В инфоблок каталога NORDEN добавлен товар.\n\nНазвание: #PRODUCT_NAME#\nID: #PRODUCT_ID#\nСсылка: #PRODUCT_URL#"
    );

    nordenEnsureEventType(
        'FEEDBACK_FORM',
        'Обратная связь с сайта NORDEN',
        "#EMAIL_TO# — адрес получателя\n#AUTHOR# — имя отправителя\n#AUTHOR_EMAIL# — e-mail отправителя\n#TEXT# — сообщение"
    );
    $feedbackTemplateId = nordenEnsureMailTemplate(
        'FEEDBACK_FORM',
        'Новое обращение с сайта NORDEN',
        "Новое сообщение с сайта NORDEN.\n\nИмя: #AUTHOR#\nE-mail: #AUTHOR_EMAIL#\n\nСообщение:\n#TEXT#"
    );
    COption::SetOptionString('norden','feedback_event_template_id',(string)$feedbackTemplateId);

    nordenEnsureEventType(
        'NEW_USER_CONFIRM',
        'Подтверждение регистрации NORDEN',
        "#USER_ID# — ID пользователя\n#EMAIL# — e-mail пользователя\n#CONFIRM_CODE# — код подтверждения"
    );
    nordenReplaceMailTemplate(
        'NEW_USER_CONFIRM',
        'NORDEN — подтвердите регистрацию',
        "Здравствуйте, #NAME#!\n\nЧтобы завершить регистрацию на сайте NORDEN, перейдите по ссылке:\nhttps://#SERVER_NAME#/personal/confirm/?confirm_user_id=#USER_ID#&confirm_code=#CONFIRM_CODE#\n\nЕсли ссылка не открылась, введите код подтверждения на этой же странице.\n\nС уважением, команда NORDEN."
    );

    COption::SetOptionString('main','new_user_registration','Y');
    COption::SetOptionString('main','new_user_email_required','Y');
    COption::SetOptionString('main','new_user_registration_email_confirmation','Y');
    COption::SetOptionString('main','captcha_registration','Y');

    // Штатная оптимизация главного модуля: объединение CSS/JS и сжатые копии.
    COption::SetOptionString('main','optimize_css_files','Y');
    COption::SetOptionString('main','optimize_js_files','Y');
    COption::SetOptionString('main','use_minified_assets','Y');
    COption::SetOptionString('main','compres_css_js_files',extension_loaded('zlib') ? 'Y' : 'N');
    if (!extension_loaded('zlib')) {
        AddMessage2Log('Расширение zlib недоступно: создание .gz-копий CSS/JS не включено. Проверьте PHP extensions на хостинге.','norden.performance');
    }

    // Файлы страниц копируются на сервер напрямую, поэтому добавляем правила ЧПУ программно.
    $rewriteRules = [
        ['SITE_ID'=>SITE_ID,'CONDITION'=>'#^/catalog/#','RULE'=>'','ID'=>'bitrix:catalog','PATH'=>'/catalog/index.php'],
        ['SITE_ID'=>SITE_ID,'CONDITION'=>'#^/news/#','RULE'=>'','ID'=>'bitrix:news','PATH'=>'/news/index.php'],
    ];
    foreach ($rewriteRules as $rule) {
        // CUrlRewriter::GetList() returns an array, not CDBResult.
        $existingRules = CUrlRewriter::GetList([
            'SITE_ID'=>SITE_ID,
            'CONDITION'=>$rule['CONDITION'],
        ]);
        if (empty($existingRules)) CUrlRewriter::Add($rule);
    }

    $site = new CSite();
    $siteRow = CSite::GetByID(SITE_ID)->Fetch();
    if ($siteRow) {
        $site->Update(SITE_ID,[
            'SITE_NAME'=>'NORDEN',
            'SERVER_NAME'=>'levislmf.beget.tech',
            'TEMPLATE'=>[['CONDITION'=>'','SORT'=>1,'TEMPLATE'=>'college_template']],
        ]);
    }

    echo '<main style="max-width:760px;margin:48px auto;padding:32px;font:16px/1.6 Arial,sans-serif;background:#f3f2ec;color:#202923">';
    echo '<h1>Структура NORDEN готова</h1>';
    echo '<p>Подготовлены 5 инфоблоков, свойства товаров, пять категорий каталога, права контент-менеджера и почтовые шаблоны.</p>';
    echo '<p><strong>Товары, новости, заказы, обращения и пользователи не добавлялись.</strong></p>';
    echo '<p>Регистрация настроена с CAPTCHA и подтверждением e-mail. Объединение CSS/JS включено; сжатые копии создаются при наличии zlib. Менеджеров нужно создать самостоятельно и добавить в группу «Контент-менеджер NORDEN».</p>';
    echo '<p><a href="/">Открыть сайт</a> · <a href="/bitrix/admin/iblock_admin.php?lang=ru">Управление инфоблоками</a></p>';
    echo '<p style="color:#9a4f30">После проверки обязательно удалите /local/tools/setup_structure.php.</p></main>';
} catch (Throwable $error) {
    AddMessage2Log($error->getMessage(),'norden.structure');
    http_response_code(500);
    echo '<h2>Не удалось подготовить структуру</h2><pre>'.htmlspecialcharsbx($error->getMessage()).'</pre>';
}
