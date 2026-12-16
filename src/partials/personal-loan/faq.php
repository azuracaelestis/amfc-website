<?php
/* PORT THIS — 個人貸款 (Figma 496:88), 常見問題 (Figma 487:628-661). Disclosure buttons + hidden panels, toggled by
   initVehicleLoanFaq() (aria-expanded). A newline in an answer starts a new paragraph; lines starting with "• " become a bulleted list (Figma shows only collapsed questions). */
?>
<section id="faq" class="amfc-vl-section amfc-vl-faq">
	<h2 class="amfc-vl__title"><?= e(t('personal.faq.title')) ?></h2>
	<ul class="amfc-vl-faq__list">
		<?php for ($i = 1; $i <= 5; $i++):
			$answer = t("personal.faq.$i.a");
		?>
			<li class="amfc-vl-faq__item">
				<h3 class="amfc-vl-faq__heading">
					<button type="button" class="amfc-vl-faq__toggle" aria-expanded="false" aria-controls="vlFaq<?= $i ?>">
						<span class="amfc-vl-faq__q"><?= e(t("personal.faq.$i.q")) ?></span>
						<span class="amfc-vl-faq__icon" aria-hidden="true"></span>
					</button>
				</h3>
				<div id="vlFaq<?= $i ?>" class="amfc-vl-faq__panel" hidden>
					<?php
					// "\n" starts a new paragraph; consecutive lines beginning with "• " form one bulleted list.
					$blocks = [];
					foreach (explode("\n", $answer) as $line) {
						if (strpos($line, '• ') === 0) {
							$last = count($blocks) - 1;
							if ($last >= 0 && $blocks[$last]['type'] === 'list') {
								$blocks[$last]['lines'][] = substr($line, strlen('• '));
							} else {
								$blocks[] = ['type' => 'list', 'lines' => [substr($line, strlen('• '))]];
							}
						} else {
							$blocks[] = ['type' => 'p', 'lines' => [$line]];
						}
					}
					foreach ($blocks as $block):
						if ($block['type'] === 'list'): ?>
							<ul class="amfc-vl-faq__bullets">
								<?php foreach ($block['lines'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
							</ul>
						<?php else: ?>
							<p><?= e($block['lines'][0]) ?></p>
						<?php endif;
					endforeach; ?>
				</div>
			</li>
		<?php endfor; ?>
	</ul>
</section>
