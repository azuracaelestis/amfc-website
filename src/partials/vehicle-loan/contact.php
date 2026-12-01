<?php
/* PORT THIS — 請專人與我聯繫 (Figma 487:662-732). Visual form only: no action, no submission —
   initVehicleLoanForm() just blocks the native submit. AMFC wires the real endpoint. The 勞保
   dropdown options are STUB (Figma shows the control, not its choices). */
?>
<section id="contact" class="amfc-vl-section amfc-vl-contact">
	<div class="amfc-vl-contact__inner">
		<?php /* Dissolve reveal (opacity only, once): the form first, the illustration 200ms behind it. */ ?>
		<div class="amfc-vl-contact__form-col" data-aos="fade" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-once="true">
			<header class="amfc-vl-contact__head">
				<h2 class="amfc-vl-contact__title"><?= e(t('vehicle.contact.title')) ?></h2>
				<p class="amfc-vl-contact__subtitle"><?= e(t('vehicle.contact.subtitle')) ?></p>
			</header>
			<form class="amfc-vl-form" data-vl-form novalidate>
				<div class="amfc-vl-field">
					<label for="vlName"><?= e(t('vehicle.contact.name')) ?><span class="amfc-vl-field__req" aria-hidden="true">*</span></label>
					<input id="vlName" name="name" type="text" autocomplete="name" required />
				</div>
				<div class="amfc-vl-field">
					<label for="vlAge"><?= e(t('vehicle.contact.age')) ?><span class="amfc-vl-field__req" aria-hidden="true">*</span></label>
					<input id="vlAge" name="age" type="text" inputmode="numeric" required />
				</div>
				<div class="amfc-vl-field">
					<label for="vlLabor"><?= e(t('vehicle.contact.labor')) ?><span class="amfc-vl-field__req" aria-hidden="true">*</span></label>
					<select id="vlLabor" name="labor" required>
						<option value="" selected><?= e(t('vehicle.contact.labor.placeholder')) ?></option>
						<option value="yes"><?= e(t('vehicle.contact.labor.yes')) ?></option>
						<option value="no"><?= e(t('vehicle.contact.labor.no')) ?></option>
					</select>
				</div>
				<div class="amfc-vl-field">
					<label for="vlPhone"><?= e(t('vehicle.contact.phone')) ?></label>
					<input id="vlPhone" name="phone" type="tel" autocomplete="tel" />
				</div>
				<div class="amfc-vl-field">
					<label for="vlEmail"><?= e(t('vehicle.contact.email')) ?></label>
					<input id="vlEmail" name="email" type="email" autocomplete="email" />
				</div>
				<p class="amfc-vl-form__consent"><?= e(t('vehicle.contact.consent')) ?></p>
				<button type="submit" class="btn btn-primary rounded-pill amfc-btn amfc-vl-form__submit" data-track="vehicle-contact-submit"><span class="amfc-btn__label"><?= e(t('vehicle.contact.submit')) ?></span></button>
			</form>
		</div>
		<div class="amfc-vl-contact__art" data-aos="fade" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-once="true" data-aos-delay="200">
			<?php /* Three layers on one canvas: the man, the envelope bubble and the yellow dashes (split so the bubble can
			         pop in and wiggle, see .amfc-vl-contact__bubble in the CSS). Only the man carries the alt text. */ ?>
			<span class="amfc-vl-contact__scene">
				<img class="amfc-vl-contact__man" src="<?= e(asset('images/vehicle-loan/contact.png')) ?>" alt="<?= e(t('vehicle.contact.image_alt')) ?>" width="732" height="488" loading="lazy" />
				<img class="amfc-vl-contact__dashes" src="<?= e(asset('images/vehicle-loan/contact-dashes.png')) ?>" alt="" width="732" height="488" loading="lazy" aria-hidden="true" />
				<img class="amfc-vl-contact__bubble" src="<?= e(asset('images/vehicle-loan/contact-bubble.png')) ?>" alt="" width="732" height="488" loading="lazy" aria-hidden="true" />
			</span>
		</div>
	</div>
</section>
