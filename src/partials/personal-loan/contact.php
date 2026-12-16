<?php
/* PORT THIS — 個人貸款 (Figma 496:88), 請專人與我聯繫 (Figma 487:662-732). Visual form only: no action, no submission —
   initVehicleLoanForm() just blocks the native submit. AMFC wires the real endpoint. The 勞保
   dropdown options are STUB (Figma shows the control, not its choices). */
?>
<section id="contact" class="amfc-vl-section amfc-vl-contact">
	<div class="amfc-vl-contact__inner">
		<?php /* Dissolve reveal (opacity only, once): the form first, the illustration 200ms behind it. */ ?>
		<div class="amfc-vl-contact__form-col" data-aos="fade" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-once="true">
			<header class="amfc-vl-contact__head">
				<h2 class="amfc-vl-contact__title"><?= e(t('personal.contact.title')) ?></h2>
				<p class="amfc-vl-contact__subtitle"><?= e(t('personal.contact.subtitle')) ?></p>
			</header>
			<form class="amfc-vl-form" data-vl-form novalidate>
				<div class="amfc-vl-field">
					<label for="vlName"><?= e(t('personal.contact.name')) ?><span class="amfc-vl-field__req" aria-hidden="true">*</span></label>
					<input id="vlName" name="name" type="text" autocomplete="name" required />
				</div>
				<div class="amfc-vl-field">
					<label for="vlAge"><?= e(t('personal.contact.age')) ?><span class="amfc-vl-field__req" aria-hidden="true">*</span></label>
					<input id="vlAge" name="age" type="text" inputmode="numeric" required />
				</div>
				<div class="amfc-vl-field">
					<label for="vlLabor"><?= e(t('personal.contact.labor')) ?><span class="amfc-vl-field__req" aria-hidden="true">*</span></label>
					<select id="vlLabor" name="labor" required>
						<option value="" selected><?= e(t('personal.contact.labor.placeholder')) ?></option>
						<option value="yes"><?= e(t('personal.contact.labor.yes')) ?></option>
						<option value="no"><?= e(t('personal.contact.labor.no')) ?></option>
					</select>
				</div>
				<div class="amfc-vl-field">
					<label for="vlPhone"><?= e(t('personal.contact.phone')) ?></label>
					<input id="vlPhone" name="phone" type="tel" autocomplete="tel" />
				</div>
				<div class="amfc-vl-field">
					<label for="vlEmail"><?= e(t('personal.contact.email')) ?></label>
					<input id="vlEmail" name="email" type="email" autocomplete="email" />
				</div>
				<p class="amfc-vl-form__consent"><?= e(t('personal.contact.consent')) ?></p>
				<button type="submit" class="btn btn-primary rounded-pill amfc-btn amfc-vl-form__submit" data-track="personal-contact-submit"><span class="amfc-btn__label"><?= e(t('personal.contact.submit')) ?></span></button>
			</form>
		</div>
		<div class="amfc-vl-contact__art" data-aos="fade" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-once="true" data-aos-delay="200">
			<?php /* Three layers on one canvas, as on the vehicle page, so the envelope bubble can pop in and wiggle and
			         the dashes can blink. Only the person carries the alt text. */ ?>
			<span class="amfc-pl-contact__scene">
				<img class="amfc-pl-contact__img" src="<?= e(asset('images/personal-loan/contact-man.png')) ?>" alt="<?= e(t('personal.contact.image_alt')) ?>" width="876" height="900" loading="lazy" />
				<img class="amfc-vl-contact__dashes" src="<?= e(asset('images/personal-loan/contact-dashes.png')) ?>" alt="" width="876" height="900" loading="lazy" aria-hidden="true" />
				<img class="amfc-vl-contact__bubble" src="<?= e(asset('images/personal-loan/contact-bubble.png')) ?>" alt="" width="876" height="900" loading="lazy" aria-hidden="true" />
			</span>
		</div>
	</div>
</section>
