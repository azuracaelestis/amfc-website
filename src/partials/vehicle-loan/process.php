<?php
/* PORT THIS — 申貸流程 (Figma 487:545-570): four steps on a connected timeline inside a lavender panel. */
$steps = [1 => 'step-support.png', 2 => 'step-app.png', 3 => 'step-sign.png', 4 => 'step-done.png'];
?>
<section id="process" class="amfc-vl-section amfc-vl-process">
	<div class="amfc-vl-process__panel">
		<h2 class="amfc-vl__title"><?= e(t('vehicle.process.title')) ?></h2>
		<?php /* Timeline reveal: the wrapper's own data-aos adds .aos-animate, which the CSS keys off to fill the
		         rail left to right over 1.8s. Each step fades in 600ms apart, i.e. as the fill reaches its dot,
		         and its dot then fills in its white centre (see .amfc-vl-process__dot::after in the CSS). Steps
		         are anchored to the wrapper so all four start together. AOS honours reduced motion. */ ?>
		<div id="vlProcessList" class="amfc-vl-process__timeline" data-aos="vl-timeline" data-aos-once="true" data-aos-anchor-placement="center-bottom">
		<ol class="amfc-vl-process__list">
			<?php foreach ($steps as $n => $file): ?>
				<li class="amfc-vl-process__step" data-aos="fade-up" data-aos-duration="600" data-aos-easing="ease-out-cubic" data-aos-once="true" data-aos-anchor="#vlProcessList" data-aos-anchor-placement="center-bottom" data-aos-delay="<?= ($n - 1) * 600 ?>">
					<img src="<?= e(asset('images/vehicle-loan/' . $file)) ?>" alt="<?= e(t("vehicle.process.$n.alt")) ?>" width="221" height="221" loading="lazy" />
					<span class="amfc-vl-process__dot" aria-hidden="true"></span>
					<div class="amfc-vl-process__card">
						<h3 class="amfc-vl-process__name"><?= e(t("vehicle.process.$n.title")) ?></h3>
						<p class="amfc-vl-process__desc"><?= e(t("vehicle.process.$n.body")) ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		</div>
		<a href="" class="btn btn-primary rounded-pill amfc-btn amfc-vl__cta" data-track="vehicle-process-cta"><span class="amfc-btn__label"><?= e(t('vehicle.cta.apply')) ?></span></a>
	</div>
</section>
