<?php
/* PORT THIS — hero (Figma 487:406 gradient + 487:407-525). Illustrations are decorative (alt="");
   the tags and headline carry the information. Positioned on a 1440px stage like the Figma frame. */
$img = fn (string $f) => e(asset('images/vehicle-loan/' . $f));
?>
<section class="amfc-vl-hero">
	<div class="amfc-vl-hero__stage">
		<img class="amfc-vl-hero__ellipse" src="<?= $img('hero-ellipse.svg') ?>" alt="" width="1341" height="1341" />
		<img class="amfc-vl-hero__sparkle" src="<?= $img('hero-sparkle.svg') ?>" alt="" width="232" height="107" />
		<img class="amfc-vl-hero__scooter" src="<?= $img('hero-scooter.png') ?>" alt="" width="380" height="397" fetchpriority="high" />
		<img class="amfc-vl-hero__car" src="<?= $img('hero-car.png') ?>" alt="" width="523" height="347" fetchpriority="high" />
		<img class="amfc-vl-hero__man" src="<?= $img('hero-man.png') ?>" alt="" width="376" height="474" fetchpriority="high" />

		<p class="amfc-vl-tag amfc-vl-tag--term">
			<span class="amfc-vl-tag__label"><?= e(t('vehicle.hero.tag.term.label')) ?></span>
			<span class="amfc-vl-tag__value"><?= e(t('vehicle.hero.tag.term.value')) ?></span>
		</p>
		<p class="amfc-vl-tag amfc-vl-tag--max">
			<span class="amfc-vl-tag__label"><?= e(t('vehicle.hero.tag.max.label')) ?></span>
			<span class="amfc-vl-tag__value"><?= e(t('vehicle.hero.tag.max.value')) ?></span>
		</p>

		<h1 class="amfc-vl-hero__title"><?= e(t('vehicle.hero.title')) ?></h1>
		<p class="amfc-vl-hero__subtitle"><?= e(t('vehicle.hero.subtitle')) ?></p>
	</div>
</section>
