<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Listener;

use OCA\CustomPublicShareLinks\AppInfo\Application;
use OCA\CustomPublicShareLinks\Service\AppSettings;
use OCA\Files\Event\LoadAdditionalScriptsEvent;
use OCP\AppFramework\Services\IInitialState;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\IURLGenerator;
use OCP\Util;

/**
 * Loads the scripts that rewrite links in Files, where Nextcloud builds them in the browser.
 *
 * @template-implements IEventListener<LoadAdditionalScriptsEvent>
 */
final class LoadFilesPageScriptsListener implements IEventListener {
	/**
	 * The entry point, main-files-page, and every script it imports. Nextcloud adds a version to the
	 * address of the scripts listed here, so that browsers don't use an old copy after an update.
	 */
	private const SCRIPTS = ['main-files-page', 'rewrite-copied-links', 'rewrite-qr-codes', 'rewrite-share-link'];

	public function __construct(
		private AppSettings $settings,
		private IInitialState $initialState,
		private IURLGenerator $urlGenerator,
	) {
	}

	#[\Override]
	public function handle(Event $event): void {
		$publicAddress = $this->settings->getPublicAddress();
		if ($publicAddress === null) {
			return;
		}
		$this->initialState->provideInitialState('files-page', [
			'webRoot' => $this->urlGenerator->getWebroot(),
			'publicAddress' => $publicAddress->value,
			'shouldRewriteQrCodes' => $this->settings->shouldRewriteQrCodes(),
		]);

		foreach (self::SCRIPTS as $script) {
			Util::addScript(Application::APP_ID, $script);
		}
	}
}
