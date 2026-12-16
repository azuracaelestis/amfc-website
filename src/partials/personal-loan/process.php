<?php
/* PORT THIS — 個人貸款 (Figma 496:88), 申貸流程 (Figma 487:545-570): four steps on a connected timeline inside a lavender panel. */
$steps = [1 => 'vehicle-loan/step-support.png', 2 => 'vehicle-loan/step-app.png', 3 => 'vehicle-loan/step-sign.png', 4 => 'personal-loan/step-done.png'];
?>
<section id="process" class="amfc-vl-section amfc-vl-process">
	<div class="amfc-vl-process__panel">
		<h2 class="amfc-vl__title"><?= e(t('personal.process.title')) ?></h2>
		<?php /* Timeline reveal: the wrapper's own data-aos adds .aos-animate, which the CSS keys off to fill the
		         rail left to right over 1.8s. Each step fades in 600ms apart, i.e. as the fill reaches its dot,
		         and its dot then fills in its white centre (see .amfc-vl-process__dot::after in the CSS). Steps
		         are anchored to the wrapper so all four start together. AOS honours reduced motion. */ ?>
		<div id="vlProcessList" class="amfc-vl-process__timeline" data-aos="vl-timeline" data-aos-once="true" data-aos-anchor-placement="center-bottom">
		<ol class="amfc-vl-process__list">
			<?php foreach ($steps as $n => $file): ?>
				<li class="amfc-vl-process__step" data-aos="fade-up" data-aos-duration="600" data-aos-easing="ease-out-cubic" data-aos-once="true" data-aos-anchor="#vlProcessList" data-aos-anchor-placement="center-bottom" data-aos-delay="<?= ($n - 1) * 600 ?>">
					<img src="<?= e(asset('images/' . $file)) ?>" alt="<?= e(t("personal.process.$n.alt")) ?>" width="221" height="221" loading="lazy" />
					<span class="amfc-vl-process__dot" aria-hidden="true"></span>
					<div class="amfc-vl-process__card">
						<h3 class="amfc-vl-process__name"><?= e(t("personal.process.$n.title")) ?></h3>
						<p class="amfc-vl-process__desc"><?= e(t("personal.process.$n.body")) ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		</div>
		<a href="" class="btn btn-primary rounded-pill amfc-btn amfc-vl__cta" data-track="personal-process-cta"><span class="amfc-btn__label"><?= e(t('personal.cta.apply')) ?></span></a>
	</div>
</section>
