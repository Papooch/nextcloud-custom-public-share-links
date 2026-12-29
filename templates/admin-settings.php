<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

/** @var array{
 *     configuredAddress: string, isAddressInvalid: bool, isAddressReadOnly: bool,
 * } $_ */
/** @var \OCP\IL10N $l */
?>
<form id="custom-public-share-links" class="section">
	<h2><?php p($l->t('Custom Public Share Links')); ?></h2>
	<p class="settings-hint">
		<?php p($l->t('Replaces all public share links so they will use this address, instead of the default one. Works for the copy button, mobile and desktop apps, and other clients of the share API.')); ?>
	</p>

	<p>
		<label for="custom-public-share-links-url"><?php p($l->t('Public address')); ?></label>
		<input type="text" inputmode="url" id="custom-public-share-links-url" name="url"
			placeholder="https://share.example.com"
			value="<?php p($_['configuredAddress']); ?>"
			<?php if ($_['isAddressReadOnly']) { ?>readonly<?php } ?>>
		<?php if ($_['isAddressReadOnly']) { ?>
			<em><?php p($l->t('Set in config.php')); ?></em>
		<?php } ?>
	</p>
	<?php if ($_['isAddressInvalid']) { ?>
		<p class="custom-public-share-links-error"><?php p($l->t('This address is not valid, default address will be used.')); ?></p>
	<?php } ?>

	<button type="submit" class="primary"><?php p($l->t('Save')); ?></button>
	<span id="custom-public-share-links-result" role="status"></span>
</form>
