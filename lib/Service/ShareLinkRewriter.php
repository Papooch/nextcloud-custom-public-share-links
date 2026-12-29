<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Service;

/**
 * Rewrites share links from the private to the public address. Other links to the same Nextcloud
 * stay as they are.
 */
final class ShareLinkRewriter {
	private const SHARE_PATH = '(?:/index\.php)?/s/[A-Za-z0-9-]++(?!\w)';

	public function __construct(
		private string $privateAddress,
		private string $publicAddress,
	) {
	}

	/**
	 * Rewrites every share link in a plain or HTML text.
	 */
	public function rewriteLinksInText(string $text): string {
		$shareLink = '#' . preg_quote($this->privateAddress, '#') . '(?=' . self::SHARE_PATH . ')#';
		return $this->replace($shareLink, $this->publicAddress, $text);
	}

	/**
	 * Rewrites the "url" fields in a finished JSON or XML answer of the share API.
	 *
	 * Notes, labels and file names can't imitate such a field, because their quotes and angle
	 * brackets are escaped in the answer.
	 */
	public function rewriteUrlFieldsInApiAnswer(string $answer): string {
		$jsonPath = str_replace('/', '\\\\/', self::SHARE_PATH);
		$jsonField = '#(?<="url":")' . preg_quote($this->escapeForJson($this->privateAddress), '#') . '(?=' . $jsonPath . '")#';
		$xmlField = '#(?<=<url>)' . preg_quote($this->privateAddress, '#') . '(?=' . self::SHARE_PATH . '</url>)#';

		$answerWithJsonRewritten = $this->replace($jsonField, $this->escapeForJson($this->publicAddress), $answer);
		return $this->replace($xmlField, $this->publicAddress, $answerWithJsonRewritten);
	}

	private function escapeForJson(string $address): string {
		return trim(json_encode($address, JSON_THROW_ON_ERROR), '"');
	}

	/**
	 * @param non-empty-string $pattern
	 */
	private function replace(string $pattern, string $replacement, string $subject): string {
		return preg_replace_callback($pattern, static fn (): string => $replacement, $subject)
			?? throw new \RuntimeException('Could not search for share links: ' . preg_last_error_msg());
	}
}
