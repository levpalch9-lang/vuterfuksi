<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<footer class="site-footer">
  <div class="container">
    <?php $nordenEmail = trim((string)COption::GetOptionString('main','email_from','')); ?>
    <div class="footer-grid">
      <div class="footer-brand-block">
        <a class="brand brand--footer" href="/"><span class="brand__mark">N</span><span class="brand__word">NORDEN<small>OUTDOOR EQUIPMENT</small></span></a>
        <p>Выходи за пределы привычного.<br>Мы поможем подготовиться к маршруту.</p>
        <a class="footer-contact-link" href="/contacts/">Связаться с нами <span>↗</span></a>
      </div>
      <nav class="footer-nav" aria-label="Навигация по сайту">
        <h3>Разделы</h3>
        <a href="/catalog/">Каталог</a>
        <a href="/news/">Новости и маршруты</a>
        <a href="/about/">О компании</a>
        <a href="/contacts/">Контакты</a>
      </nav>
      <nav class="footer-nav" aria-label="Информация покупателям">
        <h3>Покупателям</h3>
        <a href="/how-to-buy/">Как купить</a>
        <a href="/delivery/">Доставка</a>
        <a href="/guarantee/">Гарантия и возврат</a>
        <a href="/personal/">Личный кабинет</a>
      </nav>
      <div class="footer-contact">
        <h3>На связи</h3>
        <?php if ($nordenEmail !== ''): ?>
          <a href="mailto:<?=htmlspecialcharsbx($nordenEmail)?>"><?=htmlspecialcharsbx($nordenEmail)?></a>
        <?php else: ?>
          <a href="/contacts/">Форма обратной связи</a>
        <?php endif; ?>
        <p>Поможем разобраться с выбором снаряжения и деталями заказа.</p>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?=date('Y')?> NORDEN. Снаряжение для больших маршрутов.</span>
      <span>Сделано с любовью к маршрутам.</span>
    </div>
  </div>
</footer>
</div>
<script src="<?=htmlspecialcharsbx(SITE_TEMPLATE_PATH)?>/script.js?v=20261219-6" defer></script>
</body></html>
