<?php
/* PORT THIS — 個人貸款 (Figma 496:88), 貸款資訊說明 (Figma 487:733-782). Table is real HTML (the Figma layer is an outlined
   vector); all figures are STUB copy from the design, not confirmed product terms. */
$rows = ['principal', 'term', 'rate', 'monthly', 'interest', 'total'];
?>
<section class="amfc-vl-section amfc-vl-rates">
	<?php /* Dissolve reveal (opacity only, once): each block fades in as it scrolls into view. */ ?>
	<h2 class="amfc-vl__title" data-aos="fade" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-once="true"><?= e(t('personal.rates.title')) ?></h2>
	<div class="amfc-vl-rates__stats" data-aos="fade" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-once="true" data-aos-delay="100">
		<div class="amfc-vl-rates__stat">
			<p class="amfc-vl-rates__stat-value"><?= e(t('personal.rates.term.value')) ?></p>
			<p class="amfc-vl-rates__stat-label"><?= e(t('personal.rates.term.label')) ?></p>
		</div>
		<div class="amfc-vl-rates__stat">
			<p class="amfc-vl-rates__stat-value"><?= e(t('personal.rates.apr.label')) ?></p>
			<p class="amfc-vl-rates__stat-label"><?= e(t('personal.rates.apr.value')) ?></p>
		</div>
	</div>
	<table class="amfc-vl-rates__table" data-aos="fade" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-once="true" data-aos-delay="100">
		<thead>
			<tr><th scope="col"><?= e(t('personal.rates.table.item')) ?></th><th scope="col"><?= e(t('personal.rates.table.amount')) ?></th></tr>
		</thead>
		<tbody>
			<?php foreach ($rows as $row): ?>
				<tr<?= $row === 'total' ? ' class="is-total"' : '' ?>>
					<th scope="row"><?= e(t("personal.rates.row.$row.label")) ?></th>
					<td><?= e(t("personal.rates.row.$row.value")) ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<p class="amfc-vl-rates__note" data-aos="fade" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-once="true"><?= e(t('personal.rates.note')) ?></p>
</section>
