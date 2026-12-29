<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Service;

use OCA\CustomPublicShareLinks\Exception\InvalidPublicAddressException;

/**
 * The address that share links should carry, such as "https://share.example.com". An instance is
 * always valid, so nothing else in the app has to check it.
 */
final class PublicAddress {
	/**
	 * Only characters that need no escaping in HTML and XML, so the address can be put into
	 * emails and API answers as it is.
	 */
	private const PATTERN = '#^https?://(?:[a-z0-9._-]+|\[[0-9a-f:.]+\])(?::(?<port>\d{1,5}))?(?:/[a-z0-9._~%/-]*)?$#iD';

	private const HIGHEST_PORT = 65535;

	private function __construct(
		public readonly string $value,
	) {
	}

	/**
	 * @throws InvalidPublicAddressException
	 */
	public static function fromString(string $address): self {
		$trimmedAddress = rtrim(trim($address), '/');
		if (preg_match(self::PATTERN, $trimmedAddress, $matches) !== 1) {
			throw new InvalidPublicAddressException('The public address must be an http or https address without a user name, query or fragment');
		}
		if ((int)($matches['port'] ?? 0) > self::HIGHEST_PORT) {
			throw new InvalidPublicAddressException('The port of the public address is too high');
		}
		return new self($trimmedAddress);
	}
}
