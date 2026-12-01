<?php
/* PORT THIS — 貸款資訊說明 (Figma 487:733-782). Table is real HTML (the Figma layer is an outlined
   vector); all figures are STUB copy from the design, not confirmed product terms. */
$rows = ['principal', 'term', 'rate', 'monthly', 'interest', 'total'];
?>
<section class="amfc-vl-section amfc-vl-rates">
	<h2 class="amfc-vl__title"><?= e(t('vehicle.rates.title')) ?></h2>
	<div class="amfc-vl-rates__stats">
		<div class="amfc-vl-rates__stat">
			<p class="amfc-vl-rates__stat-value"><?= e(t('vehicle.rates.term.value')) ?></p>
			<p class="amfc-vl-rates__stat-label"><?= e(t('vehicle.rates.term.label')) ?></p>
		</div>
		<div class="amfc-vl-rates__stat">
			<p class="amfc-vl-rates__stat-value"><?= e(t('vehicle.rates.apr.label')) ?></p>
			<p class="amfc-vl-rates__stat-label"><?= e(t('vehicle.rates.apr.value')) ?></p>
		</div>
	</div>
	<table class="amfc-vl-rates__table">
		<thead>
			<tr><th scope="col"><?= e(t('vehicle.rates.table.item')) ?></th><th scope="col"><?= e(t('vehicle.rates.table.amount')) ?></th></tr>
		</thead>
		<tbody>
			<?php foreach ($rows as $row): ?>
				<tr<?= $row === 'total' ? ' class="is-total"' : '' ?>>
					<th scope="row"><?= e(t("vehicle.rates.row.$row.label")) ?></th>
					<td><?= e(t("vehicle.rates.row.$row.value")) ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<p class="amfc-vl-rates__note"><?= e(t('vehicle.rates.note')) ?></p>
</section>
