<?php
// PORT THIS — 個人貸款 page entry (Figma 496:88). One file per page, no routing.
require __DIR__ . '/../src/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="zh-Hant-TW">
<head>
	<?php partial('layout/head', ['page_title' => t('personal.page_title'), 'canonical_path' => 'personal-loan']) ?>
</head>
<body class="theme-2026">
	<?php partial('layout/header') ?>

	<main class="amfc-vl">
		<?php partial('personal-loan/hero') ?>
		<div class="amfc-vl-sheet">
			<?php partial('personal-loan/tabs') ?>
			<?php partial('personal-loan/features') ?>
			<?php partial('personal-loan/process') ?>
			<div class="amfc-vl-band">
				<?php partial('personal-loan/requirements') ?>
				<?php partial('personal-loan/calculator') ?>
			</div>
			<?php partial('personal-loan/rates') ?>
			<?php partial('personal-loan/contact') ?>
			<?php partial('personal-loan/faq') ?>
		</div>
	</main>

	<?php partial('layout/footer') ?>
	<?php partial('layout/scripts') ?>
</body>
</html>
