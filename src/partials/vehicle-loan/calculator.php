<?php
/* PORT THIS — 試算看看 (Figma 487:583-627). Markup is the real controls (toggle buttons + two
   range inputs); initVehicleLoanCalculator() in amfc-2026.js fills the result. The formula there is
   a STUB (fixed 15.99% APR, standard amortisation) — AMFC replaces it with their real pricing. */
?>
<section id="calculator" class="amfc-vl-section amfc-vl-calc">
	<h2 class="amfc-vl__title"><?= e(t('vehicle.calc.title')) ?></h2>
	<?php /* The card dissolves in (opacity only, no movement), once, when it reaches the middle of the screen.
	         The two stars are children of the card, so they dissolve in with it and then blink on their own. */ ?>
	<div class="amfc-vl-calc__card" data-vl-calc data-aos="fade" data-aos-duration="1100" data-aos-easing="ease-in-out" data-aos-once="true" data-aos-anchor-placement="top-center">
		<img class="amfc-vl-calc__star amfc-vl-calc__star--left" src="<?= e(asset('images/vehicle-loan/calc-star-left.svg')) ?>" alt="" width="37" height="39" aria-hidden="true" />
		<img class="amfc-vl-calc__star amfc-vl-calc__star--right" src="<?= e(asset('images/vehicle-loan/calc-star-right.svg')) ?>" alt="" width="44" height="46" aria-hidden="true" />
		<div class="amfc-vl-calc__form">
			<div class="amfc-vl-calc__choices">
				<div class="amfc-vl-calc__row">
					<span class="amfc-vl-calc__label"><?= e(t('vehicle.calc.want')) ?></span>
					<div class="amfc-vl-calc__pills">
						<button type="button" class="amfc-vl-pill is-active" aria-pressed="true"><?= e(t('vehicle.calc.kind.car')) ?></button>
						<button type="button" class="amfc-vl-pill" aria-pressed="false"><?= e(t('vehicle.calc.kind.motorcycle')) ?></button>
					</div>
				</div>
				<div class="amfc-vl-calc__row">
					<span class="amfc-vl-calc__label"><?= e(t('vehicle.calc.type')) ?></span>
					<div class="amfc-vl-calc__pills">
						<button type="button" class="amfc-vl-pill is-active amfc-vl-pill--wide" aria-pressed="true"><?= e(t('vehicle.calc.type.used')) ?></button>
					</div>
				</div>
			</div>

			<div class="amfc-vl-calc__sliders">
				<div class="amfc-vl-calc__slider">
					<label class="amfc-vl-calc__label" for="vlAmount"><?= e(t('vehicle.calc.amount')) ?></label>
					<input id="vlAmount" class="amfc-vl-range" type="range" min="15" max="175" step="1" value="43" data-vl-amount />
					<div class="amfc-vl-calc__scale"><span><?= e(t('vehicle.calc.amount.min')) ?></span><span><?= e(t('vehicle.calc.amount.max')) ?></span></div>
				</div>
				<div class="amfc-vl-calc__slider">
					<label class="amfc-vl-calc__label" for="vlTerm"><?= e(t('vehicle.calc.term')) ?></label>
					<input id="vlTerm" class="amfc-vl-range" type="range" min="36" max="88" step="1" value="45" data-vl-term />
					<div class="amfc-vl-calc__scale"><span><?= e(t('vehicle.calc.term.min')) ?></span><span><?= e(t('vehicle.calc.term.max')) ?></span></div>
				</div>
			</div>
			<p class="amfc-vl-calc__note"><?= e(t('vehicle.calc.note')) ?></p>
		</div>

		<div class="amfc-vl-calc__result">
			<h3 class="amfc-vl-calc__result-title"><?= e(t('vehicle.calc.result.title')) ?></h3>
			<div class="amfc-vl-calc__result-body">
				<p class="amfc-vl-calc__result-label"><?= e(t('vehicle.calc.result.label')) ?></p>
				<p class="amfc-vl-calc__result-value" aria-live="polite"><span data-vl-monthly>21,502</span> <?= e(t('vehicle.calc.result.unit')) ?></p>
			</div>
			<a href="" class="btn btn-primary rounded-pill amfc-btn amfc-vl__cta" data-track="vehicle-calc-cta"><span class="amfc-btn__label"><?= e(t('vehicle.cta.apply')) ?></span></a>
		</div>
	</div>
</section>
