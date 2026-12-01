<?php
/* PORT THIS — 常見問題 (Figma 487:628-661). Disclosure buttons + hidden panels, toggled by
   initVehicleLoanFaq() (aria-expanded). Answers are STUB — Figma shows only collapsed questions. */
?>
<section id="faq" class="amfc-vl-section amfc-vl-faq">
	<h2 class="amfc-vl__title"><?= e(t('vehicle.faq.title')) ?></h2>
	<ul class="amfc-vl-faq__list">
		<?php for ($i = 1; $i <= 5; $i++): ?>
			<li class="amfc-vl-faq__item">
				<h3 class="amfc-vl-faq__heading">
					<button type="button" class="amfc-vl-faq__toggle" aria-expanded="false" aria-controls="vlFaq<?= $i ?>">
						<span class="amfc-vl-faq__q"><?= e(t("vehicle.faq.$i.q")) ?></span>
						<span class="amfc-vl-faq__icon" aria-hidden="true"></span>
					</button>
				</h3>
				<div id="vlFaq<?= $i ?>" class="amfc-vl-faq__panel" hidden>
					<p><?= e(t('vehicle.faq.answer.placeholder')) ?></p>
				</div>
			</li>
		<?php endfor; ?>
	</ul>
</section>
