<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Tests;

use OCA\CustomPublicShareLinks\Service\ShareLinkRewriter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The share API's answers are covered end to end, in tests/e2e/share-api.spec.ts.
 */
class ShareLinkRewriterTest extends TestCase {
	private const NEXTCLOUD = 'https://cloud.lan:8443/nextcloud';
	private const PUBLIC = 'https://share.example.com/public';

	private ShareLinkRewriter $rewriter;

	protected function setUp(): void {
		$this->rewriter = new ShareLinkRewriter(self::NEXTCLOUD, self::PUBLIC);
	}

	#[DataProvider('textsWithShareLinks')]
	public function testGivenTextWithShareLinksThenOnlyTheirAddressChanges(string $text, string $expectedText): void {
		$this->assertSame($expectedText, $this->rewriter->rewriteLinksInText($text));
	}

	public static function textsWithShareLinks(): array {
		return [
			'index.php, custom token and the rest of the link' => [
				'Open ' . self::NEXTCLOUD . '/index.php/s/holiday-photos/download?path=%2F.',
				'Open ' . self::PUBLIC . '/index.php/s/holiday-photos/download?path=%2F.',
			],
			'every link in HTML' => [
				'<a href="' . self::NEXTCLOUD . '/s/one">' . self::NEXTCLOUD . '/s/one</a>',
				'<a href="' . self::PUBLIC . '/s/one">' . self::PUBLIC . '/s/one</a>',
			],
		];
	}

	#[DataProvider('textsWithoutShareLinks')]
	public function testGivenTextWithoutShareLinksThenNothingChanges(string $text): void {
		$this->assertSame($text, $this->rewriter->rewriteLinksInText($text));
	}

	public static function textsWithoutShareLinks(): array {
		return [
			'internal link' => [self::NEXTCLOUD . '/index.php/f/123'],
			'longer path that starts alike' => [self::NEXTCLOUD . '/s/abc_def'],
			'another port' => ['https://cloud.lan/nextcloud/s/AbC123'],
			'dots are not wildcards' => ['https://cloudXlan:8443/nextcloud/s/AbC123'],
		];
	}
}
