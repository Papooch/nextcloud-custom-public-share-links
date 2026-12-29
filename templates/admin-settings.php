<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

/** @var array{
 *     enteredAddress: string, isAddressInvalid: bool, isAddressReadOnly: bool,
 *     shouldRewriteQrCodes: bool, isQrCodesReadOnly: bool,
 *     shouldRewriteEmails: bool, isEmailsReadOnly: bool,
 * } $_ */
/** @var \OCP\IL10N $l */
?>
<form id="custom-public-share-links" class="section">
	<h2><?php p($l->t('Custom Public Share Links')); ?></h2>
	<p class="settings-hint">
		<?php p($l->t('Rewrites all public share links so they will use this address, instead of the private one. Works for the copy button, mobile and desktop apps, and other clients of the share API.')); ?>
	</p>

	<p>
		<label for="custom-public-share-links-public-address"><?php p($l->t('Public address')); ?></label>
		<input type="text" inputmode="url" id="custom-public-share-links-public-address" name="publicAddress"
			placeholder="https://share.example.com"
			value="<?php p($_['enteredAddress']); ?>"
			<?php if ($_['isAddressReadOnly']) { ?>readonly<?php } ?>>
		<?php if ($_['isAddressReadOnly']) { ?>
			<em><?php p($l->t('Set in config.php')); ?></em>
		<?php } ?>
	</p>
	<?php if ($_['isAddressInvalid']) { ?>
		<p class="custom-public-share-links-error"><?php p($l->t('This address is not valid, the private address will be used.')); ?></p>
	<?php } ?>

	<h3><?php p($l->t('Experimental features')); ?></h3>
	<p class="settings-hint">
		<?php p($l->t('These rely on Nextcloud internals and may stop working after an update.')); ?>
	</p>
	<p>
		<input type="checkbox" class="checkbox" id="custom-public-share-links-qr-codes" name="rewriteQrCodes"
			<?php if ($_['shouldRewriteQrCodes']) { ?>checked<?php } ?>
			<?php if ($_['isQrCodesReadOnly']) { ?>disabled<?php } ?>>
		<label for="custom-public-share-links-qr-codes"><?php p($l->t('Rewrite public share links in QR codes')); ?></label>
		<?php if ($_['isQrCodesReadOnly']) { ?>
			<em><?php p($l->t('Set in config.php')); ?></em>
		<?php } ?>
	</p>
	<p>
		<input type="checkbox" class="checkbox" id="custom-public-share-links-emails" name="rewriteEmails"
			<?php if ($_['shouldRewriteEmails']) { ?>checked<?php } ?>
			<?php if ($_['isEmailsReadOnly']) { ?>disabled<?php } ?>>
		<label for="custom-public-share-links-emails"><?php p($l->t('Rewrite public share links in emails')); ?></label>
		<?php if ($_['isEmailsReadOnly']) { ?>
			<em><?php p($l->t('Set in config.php')); ?></em>
		<?php } ?>
	</p>

	<button type="submit" class="primary"><?php p($l->t('Save')); ?></button>
	<span id="custom-public-share-links-result" role="status"></span>
</form>
