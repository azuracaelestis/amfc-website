<?php // PORT THIS — 個人貸款 (Figma 496:88), 申請條件 (Figma 487:571-580): three requirement illustrations. ?>
<?php $reqs = [1 => 'req-age.png', 2 => 'req-job.png', 3 => 'req-income.png']; ?>
<section id="requirements" class="amfc-vl-section amfc-vl-requirements">
	<h2 class="amfc-vl__title"><?= e(t('personal.requirements.title')) ?></h2>
	<ul id="vlRequirementsList" class="amfc-vl-requirements__list">
		<?php foreach ($reqs as $n => $file): ?>
			<?php /* One-by-one reveal, same pattern as the features list: anchored to the list, 150ms apart,
			         once. AOS honours reduced motion. */ ?>
			<li class="amfc-vl-requirements__item" data-aos="fade-up" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true" data-aos-anchor="#vlRequirementsList" data-aos-anchor-placement="center-bottom" data-aos-delay="<?= ($n - 1) * 150 ?>">
				<span class="amfc-vl-requirements__art">
					<?php /* The first two have a part split onto its own layer (same canvas) so it can move on hover:
					         the raised fist and the head. The third gets two sparkles instead. */ ?>
					<?php if ($n === 1): ?>
						<img class="amfc-vl-requirements__fist" src="<?= e(asset('images/personal-loan/req-age-fist.png')) ?>" alt="" width="282" height="282" loading="lazy" aria-hidden="true" />
					<?php endif; ?>
					<img class="amfc-vl-requirements__body" src="<?= e(asset('images/personal-loan/' . ($n === 3 ? $file : str_replace('.png', '-body.png', $file)))) ?>" alt="<?= e(t("personal.requirements.$n.alt")) ?>" width="282" height="282" loading="lazy" />
					<?php if ($n === 2): ?>
						<img class="amfc-vl-requirements__head amfc-pl-requirements__head" src="<?= e(asset('images/personal-loan/req-job-head.png')) ?>" alt="" width="282" height="282" loading="lazy" aria-hidden="true" />
					<?php endif; ?>
					<?php if ($n === 3): ?>
						<img class="amfc-pl-requirements__spark amfc-pl-requirements__spark--lg" src="<?= e(asset('images/vehicle-loan/calc-star-right.svg')) ?>" alt="" width="44" height="46" loading="lazy" aria-hidden="true" />
						<img class="amfc-pl-requirements__spark amfc-pl-requirements__spark--sm" src="<?= e(asset('images/vehicle-loan/calc-star-left.svg')) ?>" alt="" width="37" height="39" loading="lazy" aria-hidden="true" />
					<?php endif; ?>
				</span>
				<h3 class="amfc-vl-requirements__name"><?= e(t("personal.requirements.$n")) ?></h3>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
