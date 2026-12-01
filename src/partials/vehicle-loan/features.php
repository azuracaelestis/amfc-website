<?php
/* PORT THIS — 貸款特色介紹 (Figma 487:526-544). CTA href is an intentionally empty placeholder. */
$items = [1 => 'feature-coin.png', 2 => 'feature-calendar.png', 3 => 'feature-search.png', 4 => 'feature-car.png'];
?>
<section id="features" class="amfc-vl-section amfc-vl-features">
	<h2 class="amfc-vl__title"><?= e(t('vehicle.features.title')) ?></h2>
	<ul class="amfc-vl-features__list">
		<?php foreach ($items as $n => $file): ?>
			<li class="amfc-vl-features__item">
				<img src="<?= e(asset('images/vehicle-loan/' . $file)) ?>" alt="<?= e(t("vehicle.features.$n.alt")) ?>" width="236" height="236" loading="lazy" />
				<h3 class="amfc-vl-features__name"><?= e(t("vehicle.features.$n.title")) ?></h3>
				<p class="amfc-vl-features__desc"><?= e(t("vehicle.features.$n.body")) ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
	<a href="" class="btn btn-primary rounded-pill amfc-btn amfc-vl__cta" data-track="vehicle-features-cta"><span class="amfc-btn__label"><?= e(t('vehicle.cta.apply')) ?></span></a>
</section>
