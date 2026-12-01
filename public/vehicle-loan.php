<?php
// PORT THIS — 汽機車貸款 page entry (Figma 487:400). One file per page, no routing.
require __DIR__ . '/../src/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="zh-Hant-TW">
<head>
	<?php partial('layout/head', ['page_title' => t('vehicle.page_title'), 'canonical_path' => 'vehicle-loan']) ?>
</head>
<body class="theme-2026">
	<?php partial('layout/header') ?>

	<main class="amfc-vl">
		<?php partial('vehicle-loan/hero') ?>
		<div class="amfc-vl-sheet">
			<?php partial('vehicle-loan/tabs') ?>
			<?php partial('vehicle-loan/features') ?>
			<?php partial('vehicle-loan/process') ?>
			<div class="amfc-vl-band">
				<?php partial('vehicle-loan/requirements') ?>
				<?php partial('vehicle-loan/calculator') ?>
			</div>
			<?php partial('vehicle-loan/rates') ?>
			<?php partial('vehicle-loan/contact') ?>
			<?php partial('vehicle-loan/faq') ?>
		</div>
	</main>

	<?php partial('layout/footer') ?>
	<?php partial('layout/scripts') ?>
</body>
</html>
