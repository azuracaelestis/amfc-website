<?php
/* PORT THIS — 個人貸款 (Figma 496:88), sticky section tabs (Figma 487:508-516). Anchors to the sections below; the active
   tab is set by initVehicleLoanTabs() in amfc-2026.js (no-JS: all links still work, none highlighted). */
$tabs = ['features', 'process', 'requirements', 'calculator', 'faq'];
?>
<nav class="amfc-vl-tabs" aria-label="<?= e(t('personal.tabs.label')) ?>">
	<ul class="amfc-vl-tabs__list">
		<?php foreach ($tabs as $tab): ?>
			<li><a class="amfc-vl-tabs__link" href="#<?= e($tab) ?>" data-vl-tab="<?= e($tab) ?>"><?= e(t('personal.tabs.' . $tab)) ?></a></li>
		<?php endforeach; ?>
	</ul>
</nav>
