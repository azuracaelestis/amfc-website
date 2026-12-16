<?php /* PORT THIS — 個人貸款 hero (Figma 496:88). Illustrations are decorative (alt=""). */ ?>
<?php $img = fn (string $f) => e(asset('images/' . $f)); ?>
<section class="amfc-vl-hero amfc-pl-hero">
	<div class="amfc-vl-hero__stage">
		<img class="amfc-vl-hero__ellipse" src="<?= $img('vehicle-loan/hero-ellipse.svg') ?>" alt="" width="1341" height="1341" />
		<img class="amfc-pl-hero__star amfc-pl-hero__star--top" src="<?= $img('vehicle-loan/calc-star-left.svg') ?>" alt="" width="37" height="39" />
		<img class="amfc-pl-hero__star amfc-pl-hero__star--right" src="<?= $img('vehicle-loan/calc-star-right.svg') ?>" alt="" width="44" height="46" />
		<img class="amfc-pl-hero__coins" src="<?= $img('personal-loan/hero-coins.png') ?>" alt="" width="356" height="181" />
		<img class="amfc-vl-hero__man" src="<?= $img('personal-loan/hero-woman.png') ?>" alt="" width="744" height="930" fetchpriority="high" />
		<p class="amfc-vl-tag amfc-vl-tag--term">
			<span class="amfc-vl-tag__label"><?= e(t('personal.hero.tag.term.label')) ?></span>
			<span class="amfc-vl-tag__value"><?= e(t('personal.hero.tag.term.value')) ?></span>
		</p>
		<p class="amfc-vl-tag amfc-vl-tag--max">
			<span class="amfc-vl-tag__label"><?= e(t('personal.hero.tag.max.label')) ?></span>
			<span class="amfc-vl-tag__value"><?= e(t('personal.hero.tag.max.value')) ?></span>
		</p>

		<h1 class="amfc-vl-hero__title"><?= e(t('personal.hero.title')) ?></h1>
		<p class="amfc-vl-hero__subtitle"><?= e(t('personal.hero.subtitle.1')) ?><br /><?= e(t('personal.hero.subtitle.2')) ?></p>
	</div>
</section>
