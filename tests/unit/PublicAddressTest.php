<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Tests;

use OCA\CustomPublicShareLinks\Exception\InvalidPublicAddressException;
use OCA\CustomPublicShareLinks\Service\PublicAddress;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PublicAddressTest extends TestCase {
	#[DataProvider('validAddresses')]
	public function testGivenAValidAddressThenItIsKeptWithoutTheTrailingSlash(string $enteredAddress, string $expectedAddress): void {
		$this->assertSame($expectedAddress, PublicAddress::fromString($enteredAddress)->value);
	}

	public static function validAddresses(): array {
		return [
			'host, with a slash and spaces around' => [' https://share.example.com/ ', 'https://share.example.com'],
			'port and path' => ['http://share.example.com:8443/cloud/', 'http://share.example.com:8443/cloud'],
			'IPv6' => ['https://[2001:db8::1]:8443', 'https://[2001:db8::1]:8443'],
		];
	}

	#[DataProvider('invalidAddresses')]
	public function testGivenAnInvalidAddressThenItIsRefused(string $enteredAddress): void {
		$this->expectException(InvalidPublicAddressException::class);
		PublicAddress::fromString($enteredAddress);
	}

	public static function invalidAddresses(): array {
		return [
			'no scheme' => ['share.example.com'],
			'other scheme' => ['javascript://share.example.com'],
			'no host' => ['https:///path'],
			'user name' => ['https://user@share.example.com'],
			'query' => ['https://share.example.com?a=b'],
			'fragment' => ['https://share.example.com#a'],
			'port too high' => ['https://share.example.com:65536'],
			'markup' => ['https://share.example.com/"><script>'],
			'second line' => ["https://share.example.com\nhttps://other.example.com"],
		];
	}
}
