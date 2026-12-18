# Импорт товаров из XML

Запуск выполняется через SSH/CLI из корня сайта:

php local/tools/import_xml.php /home/USER/public_html/import/products.xml

Структура файла:

<?xml version="1.0" encoding="UTF-8"?>
<products>
  <product>
    <code>trail-pack-38</code>
    <name>Рюкзак NORDEN Trail 38</name>
    <price>12990</price>
    <stock>18</stock>
    <sku>NOR-TR38</sku>
    <category>Рюкзаки</category>
    <description>Описание товара.</description>
    <image>https://images.unsplash.com/photo-1678084559483-65e6ba4d9aba</image>
  </product>
</products>

Дубликаты определяются по символьному коду (CODE): существующие позиции обновляются, новые добавляются. Отрицательная цена отклоняется обработчиком событий. После импорта проверьте число элементов в инфоблоке «Товары NORDEN».