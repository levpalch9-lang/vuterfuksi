<?php
/**
 * Одноразовое заполнение учебного проекта NORDEN.
 * Открывать в браузере только после входа администратором Bitrix; после работы удалить файл.
 */
define('NO_KEEP_STATISTIC',true);
define('NOT_CHECK_PERMISSIONS',true);
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
global $USER;
if (!$USER || !$USER->IsAdmin()) { http_response_code(403); die('Доступ разрешён только администратору Bitrix.'); }
if (!CModule::IncludeModule('iblock')) die('Не удалось подключить модуль «Информационные блоки».');
@set_time_limit(150);

function nordenBlock($code,$name,$description='') {
  $row=CIBlock::GetList([],['TYPE'=>'norden','CODE'=>$code,'CHECK_PERMISSIONS'=>'N'])->Fetch();
  if ($row) return (int)$row['ID'];
  $ib=new CIBlock();
  $id=$ib->Add(['ACTIVE'=>'Y','NAME'=>$name,'CODE'=>$code,'IBLOCK_TYPE_ID'=>'norden','SITE_ID'=>[SITE_ID],'SORT'=>100,'DESCRIPTION'=>$description,'DESCRIPTION_TYPE'=>'text','GROUP_ID'=>[2=>'R'],'INDEX_ELEMENT'=>'Y','INDEX_SECTION'=>'Y']);
  if (!$id) throw new Exception('Не удалось создать инфоблок '.$code.': '.$ib->LAST_ERROR);
  return (int)$id;
}
function nordenProperty($iblockId,$code,$name,$type='S',$sort=100) {
  $row=CIBlockProperty::GetList([],['IBLOCK_ID'=>$iblockId,'CODE'=>$code])->Fetch();
  if ($row) return (int)$row['ID'];
  $p=new CIBlockProperty();
  $id=$p->Add(['IBLOCK_ID'=>$iblockId,'NAME'=>$name,'CODE'=>$code,'ACTIVE'=>'Y','SORT'=>$sort,'PROPERTY_TYPE'=>$type,'MULTIPLE'=>'N','IS_REQUIRED'=>'N']);
  if (!$id) throw new Exception('Не удалось создать свойство '.$code.': '.$p->LAST_ERROR);
  return (int)$id;
}
function nordenDownloadPicture($url,$fileName) {
  if (!function_exists('curl_init')) return false;
  $tempBase=tempnam(sys_get_temp_dir(),'norden');
  $temp=$tempBase.'.jpg';
  @unlink($tempBase);
  $ch=curl_init($url);
  $fp=fopen($temp,'wb');
  if (!$fp) return false;
  curl_setopt_array($ch,[CURLOPT_FILE=>$fp,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>9,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_USERAGENT=>'NORDEN demo image fetch']);
  $ok=curl_exec($ch);
  $status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
  curl_close($ch); fclose($fp);
  if (!$ok || $status<200 || $status>=300 || filesize($temp)<1000) { @unlink($temp); return false; }
  $file=CFile::MakeFileArray($temp);
  if (!$file) { @unlink($temp); return false; }
  $file['name']=$fileName.'.jpg';
  return $file;
}
try {
  if (!CIBlockType::GetByID('norden')->Fetch()) {
    $type=new CIBlockType();
    if (!$type->Add(['ID'=>'norden','SECTIONS'=>'Y','IN_RSS'=>'N','SORT'=>100,'LANG'=>['ru'=>['NAME'=>'NORDEN','SECTION_NAME'=>'Категории','ELEMENT_NAME'=>'Записи']]])) throw new Exception('Не удалось создать тип инфоблоков: '.$type->LAST_ERROR);
  }
  $siteUpdater=new CSite();
  if (!$siteUpdater->Update(SITE_ID,['SITE_NAME'=>'NORDEN','TEMPLATE'=>[['CONDITION'=>'','SORT'=>1,'TEMPLATE'=>'norden']]])) throw new Exception('Не удалось назначить шаблон NORDEN: '.$siteUpdater->LAST_ERROR);

  COption::SetOptionString('main','new_user_registration','Y');
  COption::SetOptionString('main','new_user_registration_email_confirmation','Y');
  COption::SetOptionString('main','captcha_registration','Y');
  $products=nordenBlock('products','Товары NORDEN','Каталог туристического снаряжения.');
  $news=nordenBlock('news','Новости NORDEN','Новости, маршруты и советы.');
  $orders=nordenBlock('orders','Заказы','История заказов пользователей.');
  $feedback=nordenBlock('feedback','Обращения','Заявки из формы обратной связи.');
  $byGroup='c_sort'; $orderGroup='asc';
  $editor=CGroup::GetList($byGroup,$orderGroup,['STRING_ID'=>'NORDEN_EDITOR'])->Fetch();
  $editorGroupId=$editor ? (int)$editor['ID'] : 0;
  if (!$editorGroupId) {
    $group=new CGroup();
    $editorGroupId=(int)$group->Add(['ACTIVE'=>'Y','C_SORT'=>300,'NAME'=>'Контент-менеджер','STRING_ID'=>'NORDEN_EDITOR','DESCRIPTION'=>'Может редактировать новости NORDEN, без административного доступа к настройкам модулей.']);
  }
  if ($editorGroupId) {
    CIBlock::SetPermission($news,[1=>'X',2=>'R',$editorGroupId=>'W']);
    CIBlock::SetPermission($products,[1=>'X',2=>'R',$editorGroupId=>'R']);
    CIBlock::SetPermission($orders,[1=>'X',2=>'R',$editorGroupId=>'R']);
    CIBlock::SetPermission($feedback,[1=>'X',2=>'R',$editorGroupId=>'R']);
  }
  foreach ([['PRICE','Цена','N'],['STOCK','Наличие, шт.','N'],['SKU','Артикул','S'],['CATEGORY','Категория','S'],['IMAGE_URL','URL изображения','S'],['PHOTO','Изображение','F']] as $p) nordenProperty($products,$p[0],$p[1],$p[2]);
  foreach ([['IMAGE_URL','URL изображения','S'],['TAG','Тема','S']] as $p) nordenProperty($news,$p[0],$p[1],$p[2]);
  foreach ([['USER_ID','ID пользователя','N'],['STATUS','Статус','S'],['TOTAL','Сумма','N'],['ITEMS','Состав заказа','S']] as $p) nordenProperty($orders,$p[0],$p[1],$p[2]);
  foreach ([['NAME','Имя','S'],['EMAIL','E-mail','S'],['PHONE','Телефон','S'],['MESSAGE','Сообщение','S'],['SOURCE','Источник','S']] as $p) nordenProperty($feedback,$p[0],$p[1],$p[2]);

  $sections=[];
  foreach (['Рюкзаки','Палатки','Туристическая обувь','Кемпинг и кухня','Аксессуары'] as $i=>$sectionName) {
    $sectionCode='category-'.($i+1);
    $row=CIBlockSection::GetList([],['IBLOCK_ID'=>$products,'NAME'=>$sectionName],false,false,['ID','CODE'])->Fetch();
    if ($row) {
      $sectionId=(int)$row['ID'];
      if ((string)$row['CODE']!==$sectionCode) {
        $sec=new CIBlockSection();
        if (!$sec->Update($sectionId,['CODE'=>$sectionCode])) throw new Exception('Не удалось обновить код категории '.$sectionName.': '.$sec->LAST_ERROR);
      }
      $sections[$sectionName]=$sectionId;
    } else {
      $sec=new CIBlockSection();
      $sectionId=(int)$sec->Add(['IBLOCK_ID'=>$products,'NAME'=>$sectionName,'CODE'=>$sectionCode,'ACTIVE'=>'Y','SORT'=>($i+1)*100]);
      if (!$sectionId) throw new Exception('Не удалось создать категорию '.$sectionName.': '.$sec->LAST_ERROR);
      $sections[$sectionName]=$sectionId;
    }
  }

  $goods=[
   ['trail-pack-38','Рюкзак NORDEN Trail 38','Рюкзак для однодневных и лёгких многодневных маршрутов. Эргономичная спинка и продуманная организация.',12990,18,'Рюкзаки','https://images.unsplash.com/photo-1678084559483-65e6ba4d9aba?auto=format&fit=crop&w=1200&q=85'],
   ['forest-tent-2','Палатка NORDEN Forest 2','Лёгкая двухместная палатка для треккинга и кемпинга. Двухслойная конструкция и компактная упаковка.',18990,12,'Палатки','https://images.unsplash.com/photo-1631740694409-580a251e4ab8?auto=format&fit=crop&w=1200&q=85'],
   ['summit-boots','Ботинки NORDEN Summit','Треккинговые ботинки с поддержкой голеностопа для каменистых троп и переменчивой погоды.',11490,9,'Туристическая обувь','https://images.unsplash.com/photo-1689163745514-ecca45d51f0e?auto=format&fit=crop&w=1200&q=85'],
   ['camp-stove','Горелка NORDEN Campfire','Компактная газовая горелка для приготовления еды на стоянке.',3490,25,'Кемпинг и кухня','https://images.unsplash.com/photo-1742799050770-8073eac5304a?auto=format&fit=crop&w=1200&q=85'],
   ['ridge-pack-55','Рюкзак NORDEN Ridge 55','Объёмный походный рюкзак с регулировкой подвесной системы для длинных маршрутов.',16990,7,'Рюкзаки','https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1200&q=85'],
   ['alpine-sleep','Спальный мешок NORDEN Alpine','Трёхсезонный спальный мешок для комфортного отдыха после активного дня.',8990,14,'Палатки','https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1200&q=85'],
   ['steel-bottle','Термобутылка NORDEN Steel 750','Стальная термобутылка для воды и горячих напитков в дороге.',2190,34,'Аксессуары','https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=1200&q=85'],
   ['trek-poles','Палки NORDEN Trek','Пара регулируемых треккинговых палок для устойчивости на подъёмах и спусках.',4290,16,'Аксессуары','https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=1200&q=85'],
  ];
  $addedProducts=0;
  foreach($goods as $g) {
    if (CIBlockElement::GetList([],['IBLOCK_ID'=>$products,'=CODE'=>$g[0]],false,false,['ID'])->Fetch()) continue;
    $picture=nordenDownloadPicture($g[6],'norden-'.$g[0]);
    $fields=['IBLOCK_ID'=>$products,'IBLOCK_SECTION_ID'=>$sections[$g[5]],'ACTIVE'=>'Y','NAME'=>$g[1],'CODE'=>$g[0],'SORT'=>100,'PREVIEW_TEXT'=>$g[2],'DETAIL_TEXT'=>'<p>'.htmlspecialcharsbx($g[2]).'</p>','PREVIEW_TEXT_TYPE'=>'text','DETAIL_TEXT_TYPE'=>'html','PROPERTY_VALUES'=>['PRICE'=>$g[3],'STOCK'=>$g[4],'SKU'=>'NOR-'.strtoupper(substr(md5($g[0]),0,6)),'CATEGORY'=>$g[5],'IMAGE_URL'=>$g[6]]];
    if ($picture) { $fields['PREVIEW_PICTURE']=$picture; $fields['DETAIL_PICTURE']=$picture; $fields['PROPERTY_VALUES']['PHOTO']=$picture; }
    $el=new CIBlockElement();
    if ($el->Add($fields)) { $addedProducts++; if ($picture && !empty($picture['tmp_name'])) @unlink($picture['tmp_name']); } else { if ($picture && !empty($picture['tmp_name'])) @unlink($picture['tmp_name']); AddMessage2Log('NORDEN product error '.$g[0].': '.$el->LAST_ERROR,'norden'); }
  }

  $articles=[
   ['first-route','Как подготовиться к первому походу','Базовый список вещей, которые помогут чувствовать себя уверенно на первой тропе. Начните с простого и не перегружайте рюкзак.','https://images.unsplash.com/photo-1631740694409-580a251e4ab8?auto=format&fit=crop&w=1200&q=85','Гид'],
   ['pack-light','Искусство лёгкого рюкзака','Почему вес снаряжения имеет значение и как собрать комплект, в котором каждая вещь действительно нужна.','https://images.unsplash.com/photo-1678084559483-65e6ba4d9aba?auto=format&fit=crop&w=1200&q=85','Советы'],
   ['camp-kitchen','Уютная кухня под открытым небом','Компактная горелка, тёплая кружка и хороший вид: простые детали, которые делают стоянку особенной.','https://images.unsplash.com/photo-1742799050770-8073eac5304a?auto=format&fit=crop&w=1200&q=85','Кемпинг'],
  ];
  $addedNews=0;
  foreach($articles as $a) {
    if (CIBlockElement::GetList([],['IBLOCK_ID'=>$news,'=CODE'=>$a[0]],false,false,['ID'])->Fetch()) continue;
    $picture=nordenDownloadPicture($a[3],'norden-news-'.$a[0]);
    $f=['IBLOCK_ID'=>$news,'ACTIVE'=>'Y','NAME'=>$a[1],'CODE'=>$a[0],'ACTIVE_FROM'=>ConvertTimeStamp(time()-rand(1,35)*86400,'FULL'),'PREVIEW_TEXT'=>$a[2],'DETAIL_TEXT'=>'<p>'.htmlspecialcharsbx($a[2]).'</p><p>Перед выходом проверяйте прогноз, планируйте маршрут и оставляйте близким информацию о поездке. Хорошее снаряжение помогает сосредоточиться на впечатлениях.</p>','PROPERTY_VALUES'=>['IMAGE_URL'=>$a[3],'TAG'=>$a[4]]];
    if ($picture) { $f['PREVIEW_PICTURE']=$picture; $f['DETAIL_PICTURE']=$picture; }
    $el=new CIBlockElement(); if ($el->Add($f)) $addedNews++; if ($picture && !empty($picture['tmp_name'])) @unlink($picture['tmp_name']);
  }

  $demoLogin='demo_norden'; $demoEmail='demo@norden.local'; $demoPassword='Norden-demo-2026'; $userId=0;
  $by='id'; $order='asc'; $existingUser=CUser::GetList($by,$order,['=LOGIN'=>$demoLogin])->Fetch();
  if ($existingUser) $userId=(int)$existingUser['ID'];
  else { $u=new CUser(); $userId=(int)$u->Add(['LOGIN'=>$demoLogin,'EMAIL'=>$demoEmail,'NAME'=>'Демо','LAST_NAME'=>'Покупатель','ACTIVE'=>'Y','PASSWORD'=>$demoPassword,'CONFIRM_PASSWORD'=>$demoPassword,'GROUP_ID'=>[2]]); if (!$userId) AddMessage2Log('NORDEN demo user error: '.$u->LAST_ERROR,'norden'); }
  $addedOrders=0;
  if ($userId) foreach ([['Палатка Forest 2 + горелка Campfire',22890,'Выполнен'],['Рюкзак Trail 38',12990,'В обработке']] as $i=>$o) {
    $code='demo-order-'.($i+1);
    if (CIBlockElement::GetList([],['IBLOCK_ID'=>$orders,'=CODE'=>$code],false,false,['ID'])->Fetch()) continue;
    $e=new CIBlockElement();
    if ($e->Add(['IBLOCK_ID'=>$orders,'ACTIVE'=>'Y','NAME'=>'Заказ NORDEN №'.(1001+$i),'CODE'=>$code,'PROPERTY_VALUES'=>['USER_ID'=>$userId,'STATUS'=>$o[2],'TOTAL'=>$o[1],'ITEMS'=>$o[0]]])) $addedOrders++;
  }

  if (!CEventType::GetList(['TYPE_ID'=>'NORDEN_NEW_PRODUCT','LID'=>'ru'])->Fetch()) {
    $type=new CEventType();
    if (!$type->Add(['LID'=>'ru','EVENT_NAME'=>'NORDEN_NEW_PRODUCT','NAME'=>'Добавлен товар NORDEN','DESCRIPTION'=>'#ID# — ID; #NAME# — название; #CODE# — символьный код.'])) {
      AddMessage2Log('Не удалось создать тип почтового события NORDEN_NEW_PRODUCT','norden');
    }
  }
  $messageBy='id'; $messageOrder='desc';
  $mailTemplate=CEventMessage::GetList($messageBy,$messageOrder,['EVENT_NAME'=>'NORDEN_NEW_PRODUCT','LID'=>SITE_ID])->Fetch();
  if (!$mailTemplate) {
    $template=new CEventMessage();
    if (!$template->Add(['ACTIVE'=>'Y','EVENT_NAME'=>'NORDEN_NEW_PRODUCT','LID'=>[SITE_ID],'EMAIL_FROM'=>'#DEFAULT_EMAIL_FROM#','EMAIL_TO'=>'#DEFAULT_EMAIL_FROM#','SUBJECT'=>'Новый товар NORDEN: #NAME#','BODY'=>'Добавлен товар #NAME# (ID #ID#, код #CODE#).'])) {
      AddMessage2Log('Не удалось создать почтовый шаблон NORDEN_NEW_PRODUCT','norden');
    }
  }
  echo '<div style="font:16px/1.6 Arial,sans-serif;max-width:760px;margin:40px auto;padding:30px;background:#f3f2ec;color:#202923">';
  echo '<h1>NORDEN: установка завершена</h1><p>Создано инфоблоков: 4. Группа контент-менеджеров: '.(int)$editorGroupId.'. Добавлено новых товаров: '.(int)$addedProducts.'; новостей: '.(int)$addedNews.'; заказов: '.(int)$addedOrders.'.</p>';
  echo '<p>Тестовая учётная запись: <b>'.htmlspecialcharsbx($demoLogin).'</b><br>Пароль: <b>'.htmlspecialcharsbx($demoPassword).'</b></p>';
  echo '<p><a href="/">Открыть сайт</a> · <a href="/bitrix/admin/iblock_admin.php?lang=ru">Инфоблоки в админке</a></p>';
  echo '<p style="color:#9a4f30"><b>Важно:</b> удалите /local/tools/install_demo.php после завершения настройки и смените пароль тестового пользователя.</p></div>';
} catch (Throwable $e) {
  AddMessage2Log($e->getMessage(),'norden.install');
  http_response_code(500);
  echo '<h2>Ошибка установки NORDEN</h2><pre>'.htmlspecialcharsbx($e->getMessage()).'</pre>';
}