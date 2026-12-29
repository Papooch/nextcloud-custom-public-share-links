<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Service;

use OCA\CustomPublicShareLinks\AppInfo\Application;
use OCA\CustomPublicShareLinks\Exception\InvalidPublicAddressException;
use OCP\IAppConfig;
use OCP\IConfig;
use Psr\Log\LoggerInterface;

/**
 * The admin's settings. A value in config.php ("custom_public_share_links.<key>") wins over the
 * one saved on the settings page.
 */
final class AppSettings {
	public const PUBLIC_ADDRESS = 'url';
	public const REWRITE_QR_CODE = 'rewrite_qr_code';
	public const REWRITE_EMAILS = 'rewrite_emails';

	private bool $isInvalidAddressLogged = false;

	public function __construct(
		private IConfig $systemConfig,
		private IAppConfig $appConfig,
		private LoggerInterface $logger,
	) {
	}

	/**
	 * @return PublicAddress|null null when the address is not set or not valid, which turns the app off
	 */
	public function getPublicAddress(): ?PublicAddress {
		$configuredAddress = $this->getPublicAddressAsEntered();
		if ($configuredAddress === '') {
			return null;
		}
		try {
			return PublicAddress::fromString($configuredAddress);
		} catch (InvalidPublicAddressException $exception) {
			$this->logInvalidAddressOnce($exception);
			return null;
		}
	}

	/**
	 * The address as the admin entered it, valid or not.
	 */
	public function getPublicAddressAsEntered(): string {
		if ($this->isSetInConfigFile(self::PUBLIC_ADDRESS)) {
			return trim($this->systemConfig->getSystemValueString($this->configFileKey(self::PUBLIC_ADDRESS)));
		}
		return trim($this->appConfig->getValueString(Application::APP_ID, self::PUBLIC_ADDRESS));
	}

	public function shouldRewriteQrCode(): bool {
		return $this->getFlag(self::REWRITE_QR_CODE);
	}

	public function shouldRewriteEmails(): bool {
		return $this->getFlag(self::REWRITE_EMAILS);
	}

	public function isSetInConfigFile(string $key): bool {
		return $this->systemConfig->getSystemValue($this->configFileKey($key), null) !== null;
	}

	/**
	 * Saves the values, except those set in config.php: the settings page shows them read-only.
	 */
	public function save(?PublicAddress $publicAddress, bool $shouldRewriteQrCode, bool $shouldRewriteEmails): void {
		if (!$this->isSetInConfigFile(self::PUBLIC_ADDRESS)) {
			$this->appConfig->setValueString(Application::APP_ID, self::PUBLIC_ADDRESS, $publicAddress->value ?? '');
		}
		if (!$this->isSetInConfigFile(self::REWRITE_QR_CODE)) {
			$this->appConfig->setValueBool(Application::APP_ID, self::REWRITE_QR_CODE, $shouldRewriteQrCode);
		}
		if (!$this->isSetInConfigFile(self::REWRITE_EMAILS)) {
			$this->appConfig->setValueBool(Application::APP_ID, self::REWRITE_EMAILS, $shouldRewriteEmails);
		}
	}

	private function getFlag(string $key): bool {
		if ($this->isSetInConfigFile($key)) {
			return $this->systemConfig->getSystemValueBool($this->configFileKey($key));
		}
		return $this->appConfig->getValueBool(Application::APP_ID, $key);
	}

	private function configFileKey(string $key): string {
		return Application::APP_ID . '.' . $key;
	}

	private function logInvalidAddressOnce(InvalidPublicAddressException $exception): void {
		if ($this->isInvalidAddressLogged) {
			return;
		}
		$this->isInvalidAddressLogged = true;
		$this->logger->warning('Share links keep the address of this Nextcloud: ' . $exception->getMessage(), [
			'app' => Application::APP_ID,
			'exception' => $exception,
		]);
	}
}
