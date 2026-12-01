<?php // PORT THIS — 申請條件 (Figma 487:571-580): three requirement illustrations. ?>
<?php $reqs = [1 => 'req-age.png', 2 => 'req-job.png', 3 => 'req-car.png']; ?>
<section id="requirements" class="amfc-vl-section amfc-vl-requirements">
	<h2 class="amfc-vl__title"><?= e(t('vehicle.requirements.title')) ?></h2>
	<ul id="vlRequirementsList" class="amfc-vl-requirements__list">
		<?php foreach ($reqs as $n => $file): ?>
			<?php /* One-by-one reveal, same pattern as the features list: anchored to the list, 150ms apart,
			         once. AOS honours reduced motion. */ ?>
			<li class="amfc-vl-requirements__item" data-aos="fade-up" data-aos-duration="700" data-aos-easing="ease-out-cubic" data-aos-once="true" data-aos-anchor="#vlRequirementsList" data-aos-anchor-placement="center-bottom" data-aos-delay="<?= ($n - 1) * 150 ?>">
				<span class="amfc-vl-requirements__art">
					<?php /* Illustrations 1 and 2 have a body part split off as its own layer so it can move on hover:
					         the raised fist (behind the sleeve), the woman's head (in front of her shoulders) and the car's two sparkles. Both are
					         on the same canvas as the body image, so they line up exactly. */ ?>
					<?php if ($n === 1): ?>
						<img class="amfc-vl-requirements__fist" src="<?= e(asset('images/vehicle-loan/req-age-fist.png')) ?>" alt="" width="282" height="282" loading="lazy" aria-hidden="true" />
					<?php endif; ?>
					<img class="amfc-vl-requirements__body" src="<?= e(asset('images/vehicle-loan/' . $file)) ?>" alt="<?= e(t("vehicle.requirements.$n.alt")) ?>" width="282" height="282" loading="lazy" />
					<?php if ($n === 3): ?>
						<img class="amfc-vl-requirements__spark amfc-vl-requirements__spark--lg" src="<?= e(asset('images/vehicle-loan/req-car-spark-lg.png')) ?>" alt="" width="282" height="282" loading="lazy" aria-hidden="true" />
						<img class="amfc-vl-requirements__spark amfc-vl-requirements__spark--sm" src="<?= e(asset('images/vehicle-loan/req-car-spark-sm.png')) ?>" alt="" width="282" height="282" loading="lazy" aria-hidden="true" />
					<?php endif; ?>
					<?php if ($n === 2): ?>
						<img class="amfc-vl-requirements__head" src="<?= e(asset('images/vehicle-loan/req-job-head.png')) ?>" alt="" width="282" height="282" loading="lazy" aria-hidden="true" />
					<?php endif; ?>
				</span>
				<h3 class="amfc-vl-requirements__name"><?= e(t("vehicle.requirements.$n")) ?></h3>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
