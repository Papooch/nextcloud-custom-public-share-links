<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Settings;

use OCA\CustomPublicShareLinks\AppInfo\Application;
use OCA\CustomPublicShareLinks\Service\AppSettings;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\Settings\ISettings;
use OCP\Util;

final class AdminSettingsPage implements ISettings {
	private const PRIORITY = 90;

	public function __construct(
		private AppSettings $settings,
	) {
	}

	#[\Override]
	public function getForm(): TemplateResponse {
		Util::addScript(Application::APP_ID, 'main-admin-settings');
		Util::addStyle(Application::APP_ID, 'admin-settings');

		$configuredAddress = $this->settings->getPublicAddressAsEntered();
		return new TemplateResponse(Application::APP_ID, 'admin-settings', [
			'configuredAddress' => $configuredAddress,
			'isAddressInvalid' => $configuredAddress !== '' && $this->settings->getPublicAddress() === null,
			'isAddressReadOnly' => $this->settings->isSetInConfigFile(AppSettings::PUBLIC_ADDRESS),
			'shouldRewriteQrCode' => $this->settings->shouldRewriteQrCode(),
			'isQrCodeReadOnly' => $this->settings->isSetInConfigFile(AppSettings::REWRITE_QR_CODE),
			'shouldRewriteEmails' => $this->settings->shouldRewriteEmails(),
			'isEmailsReadOnly' => $this->settings->isSetInConfigFile(AppSettings::REWRITE_EMAILS),
		], TemplateResponse::RENDER_AS_BLANK);
	}

	#[\Override]
	public function getSection(): string {
		return 'sharing';
	}

	#[\Override]
	public function getPriority(): int {
		return self::PRIORITY;
	}
}
