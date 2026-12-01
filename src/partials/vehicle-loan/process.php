<?php
/* PORT THIS — 申貸流程 (Figma 487:545-570): four steps on a connected timeline inside a lavender panel. */
$steps = [1 => 'step-support.png', 2 => 'step-app.png', 3 => 'step-sign.png', 4 => 'step-done.png'];
?>
<section id="process" class="amfc-vl-section amfc-vl-process">
	<div class="amfc-vl-process__panel">
		<h2 class="amfc-vl__title"><?= e(t('vehicle.process.title')) ?></h2>
		<ol class="amfc-vl-process__list">
			<?php foreach ($steps as $n => $file): ?>
				<li class="amfc-vl-process__step">
					<img src="<?= e(asset('images/vehicle-loan/' . $file)) ?>" alt="<?= e(t("vehicle.process.$n.alt")) ?>" width="221" height="221" loading="lazy" />
					<span class="amfc-vl-process__dot" aria-hidden="true"></span>
					<div class="amfc-vl-process__card">
						<h3 class="amfc-vl-process__name"><?= e(t("vehicle.process.$n.title")) ?></h3>
						<p class="amfc-vl-process__desc"><?= e(t("vehicle.process.$n.body")) ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<a href="" class="btn btn-primary rounded-pill amfc-btn amfc-vl__cta" data-track="vehicle-process-cta"><span class="amfc-btn__label"><?= e(t('vehicle.cta.apply')) ?></span></a>
	</div>
</section>
