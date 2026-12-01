<?php
/* PORT THIS — 貸款特色介紹 (Figma 487:526-544). CTA href is an intentionally empty placeholder. */
$items = [1 => 'feature-coin.png', 2 => 'feature-calendar.png', 3 => 'feature-search.png', 4 => 'feature-car.png'];
?>
<section id="features" class="amfc-vl-section amfc-vl-features">
	<h2 class="amfc-vl__title"><?= e(t('vehicle.features.title')) ?></h2>
	<ul id="vlFeaturesList" class="amfc-vl-features__list">
		<?php foreach ($items as $n => $file): ?>
			<?php /* One-by-one reveal: every item is anchored to the list (so they start together when it scrolls
			         in) and staggered 150ms apart. AOS is already loaded and honours reduced motion. */ ?>
			<li class="amfc-vl-features__item" data-aos="fade-up" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true" data-aos-anchor="#vlFeaturesList" data-aos-anchor-placement="center-bottom" data-aos-delay="<?= ($n - 1) * 150 ?>">
				<img src="<?= e(asset('images/vehicle-loan/' . $file)) ?>" alt="<?= e(t("vehicle.features.$n.alt")) ?>" width="236" height="236" loading="lazy" />
				<h3 class="amfc-vl-features__name"><?= e(t("vehicle.features.$n.title")) ?></h3>
				<p class="amfc-vl-features__desc"><?= e(t("vehicle.features.$n.body")) ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
	<a href="" class="btn btn-primary rounded-pill amfc-btn amfc-vl__cta" data-track="vehicle-features-cta"><span class="amfc-btn__label"><?= e(t('vehicle.cta.apply')) ?></span></a>
</section>
