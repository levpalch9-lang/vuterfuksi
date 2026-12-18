<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<footer class="site-footer"><div class="container">
  <?php $nordenEmail = trim((string)COption::GetOptionString('main','email_from','')); ?>
  <div class="footer-top"><a class="brand brand--footer" href="/"><span class="brand__mark">N</span><span class="brand__word">NORDEN<small>OUTDOOR EQUIPMENT</small></span></a><p>Выходи за пределы привычного.<br>Мы позаботимся об остальном.</p><?php if ($nordenEmail !== ''): ?><a class="footer-mail" href="mailto:<?=htmlspecialcharsbx($nordenEmail)?>"><?=htmlspecialcharsbx($nordenEmail)?> ↗</a><?php else: ?><a class="footer-mail" href="/contacts/">Связаться с нами ↗</a><?php endif; ?></div>
  <div class="footer-bottom"><span>© <?=date('Y')?> NORDEN. Снаряжение для больших маршрутов.</span><div><a href="/catalog/">Каталог</a><a href="/news/">Новости</a><a href="/contacts/">Контакты</a><a href="/personal/">Кабинет</a></div><span>Сделано с любовью к маршрутам.</span></div>
</div></footer>
</div>
</body></html>