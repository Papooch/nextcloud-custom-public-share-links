<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Service;

use OCP\IURLGenerator;

/**
 * Sets up the ShareLinkRewriter for this Nextcloud and the admin's public address. The rewriter
 * itself knows nothing about Nextcloud, so that it can be tested without one.
 */
final class ShareLinkRewriterFromSettings {
	private const SAMPLE_TOKEN = 'sample';

	public function __construct(
		private AppSettings $settings,
		private IURLGenerator $urlGenerator,
	) {
	}

	/**
	 * @return ShareLinkRewriter|null null when share links should stay as they are
	 */
	public function createIfAddressIsSet(): ?ShareLinkRewriter {
		$publicAddress = $this->settings->getPublicAddress();
		$nextcloudAddress = $this->getAddressUsedInShareLinks();
		if ($publicAddress === null || $nextcloudAddress === null) {
			return null;
		}
		return new ShareLinkRewriter($nextcloudAddress, $publicAddress->value);
	}

	/**
	 * Taken from a real share link, so that it is right in a subfolder and in background jobs too.
	 */
	private function getAddressUsedInShareLinks(): ?string {
		$sampleLink = $this->urlGenerator->linkToRouteAbsolute(
			'files_sharing.sharecontroller.showShare',
			['token' => self::SAMPLE_TOKEN],
		);
		$isShareLink = preg_match('#^(?<address>https?://.+?)(?:/index\.php)?/s/' . self::SAMPLE_TOKEN . '$#', $sampleLink, $matches) === 1;
		return $isShareLink ? $matches['address'] : null;
	}
}
