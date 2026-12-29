<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

/** @var array{
 *     configuredAddress: string, isAddressInvalid: bool, isAddressReadOnly: bool,
 *     shouldRewriteQrCode: bool, isQrCodeReadOnly: bool,
 *     shouldRewriteEmails: bool, isEmailsReadOnly: bool,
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

	<h3><?php p($l->t('Experimental features')); ?></h3>
	<p class="settings-hint">
		<?php p($l->t('These rely on Nextcloud internals and may stop working after an update.')); ?>
	</p>
	<p>
		<input type="checkbox" class="checkbox" id="custom-public-share-links-qr-code" name="rewriteQrCode"
			<?php if ($_['shouldRewriteQrCode']) { ?>checked<?php } ?>
			<?php if ($_['isQrCodeReadOnly']) { ?>disabled<?php } ?>>
		<label for="custom-public-share-links-qr-code"><?php p($l->t('Replace public links in QR codes')); ?></label>
		<?php if ($_['isQrCodeReadOnly']) { ?>
			<em><?php p($l->t('Set in config.php')); ?></em>
		<?php } ?>
	</p>
	<p>
		<input type="checkbox" class="checkbox" id="custom-public-share-links-emails" name="rewriteEmails"
			<?php if ($_['shouldRewriteEmails']) { ?>checked<?php } ?>
			<?php if ($_['isEmailsReadOnly']) { ?>disabled<?php } ?>>
		<label for="custom-public-share-links-emails"><?php p($l->t('Replace public links in emails')); ?></label>
		<?php if ($_['isEmailsReadOnly']) { ?>
			<em><?php p($l->t('Set in config.php')); ?></em>
		<?php } ?>
	</p>

	<button type="submit" class="primary"><?php p($l->t('Save')); ?></button>
	<span id="custom-public-share-links-result" role="status"></span>
</form>
