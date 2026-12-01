<?php // PORT THIS — 申請條件 (Figma 487:571-580): three requirement illustrations. ?>
<?php $reqs = [1 => 'req-age.png', 2 => 'req-job.png', 3 => 'req-car.png']; ?>
<section id="requirements" class="amfc-vl-section amfc-vl-requirements">
	<h2 class="amfc-vl__title"><?= e(t('vehicle.requirements.title')) ?></h2>
	<ul class="amfc-vl-requirements__list">
		<?php foreach ($reqs as $n => $file): ?>
			<li class="amfc-vl-requirements__item">
				<img src="<?= e(asset('images/vehicle-loan/' . $file)) ?>" alt="<?= e(t("vehicle.requirements.$n.alt")) ?>" width="282" height="282" loading="lazy" />
				<h3 class="amfc-vl-requirements__name"><?= e(t("vehicle.requirements.$n")) ?></h3>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
