<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Service;

use OCA\CustomPublicShareLinks\AppInfo\Application;
use OCP\IAppConfig;
use OCP\IConfig;
use Psr\Log\LoggerInterface;

/**
 * The admin's settings. A value in config.php ("custom_public_share_links.<key>") wins over the
 * one saved on the settings page.
 */
final class AppSettings {
	public const PUBLIC_ADDRESS = 'url';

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
		$configuredAddress = $this->getConfiguredAddress();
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
	public function getConfiguredAddress(): string {
		if ($this->isSetInConfigFile(self::PUBLIC_ADDRESS)) {
			return trim($this->systemConfig->getSystemValueString($this->configFileKey(self::PUBLIC_ADDRESS)));
		}
		return trim($this->appConfig->getValueString(Application::APP_ID, self::PUBLIC_ADDRESS));
	}

	public function isSetInConfigFile(string $key): bool {
		return $this->systemConfig->getSystemValue($this->configFileKey($key), null) !== null;
	}

	/**
	 * Saves the address, unless config.php has one: the settings page then shows it read-only.
	 */
	public function save(?PublicAddress $publicAddress): void {
		if (!$this->isSetInConfigFile(self::PUBLIC_ADDRESS)) {
			$this->appConfig->setValueString(Application::APP_ID, self::PUBLIC_ADDRESS, $publicAddress->value ?? '');
		}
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
