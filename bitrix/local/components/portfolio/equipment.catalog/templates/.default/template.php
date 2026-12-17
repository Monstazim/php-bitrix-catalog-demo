<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) { return; } ?>
<section>
<h2>Оборудование</h2>
<?php if ($arResult['ERROR'] !== ''): ?>
<p><?= htmlspecialcharsbx($arResult['ERROR']) ?></p>
<?php elseif (!$arResult['ITEMS']): ?>
<p>Нет доступных позиций.</p>
<?php else: ?>
<ul>
<?php foreach ($arResult['ITEMS'] as $item): ?>
<li><?= htmlspecialcharsbx($item['NAME']) ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
</section>
