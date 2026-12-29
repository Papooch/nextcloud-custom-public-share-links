<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Middleware;

use OCA\CustomPublicShareLinks\AppInfo\Application;
use OCA\CustomPublicShareLinks\Service\ShareLinkRewriterFromSettings;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Middleware;
use OCP\AppFramework\OCSController;
use OCP\IRequest;
use Psr\Log\LoggerInterface;

/**
 * Puts the public address into the share API's answers, which the mobile and desktop apps show.
 */
final class RewriteShareApiLinksMiddleware extends Middleware {
	private const SHARE_API_PATH = '#^/apps/files_sharing/api/v1/shares(?:/|$)#';

	public function __construct(
		private IRequest $request,
		private ShareLinkRewriterFromSettings $rewriterFromSettings,
		private LoggerInterface $logger,
	) {
	}

	/**
	 * Works on the finished answer, because Nextcloud builds it before any app's middleware could
	 * change the shares in it.
	 */
	#[\Override]
	public function beforeOutput(Controller $controller, string $methodName, string $output): string {
		if (!$controller instanceof OCSController || !$this->isShareApiRequest()) {
			return $output;
		}
		try {
			return $this->rewriterFromSettings->createIfAddressIsSet()?->rewriteUrlFieldsInApiAnswer($output) ?? $output;
		} catch (\Throwable $exception) {
			$this->logger->error('Could not put the public address into the share API answer', [
				'app' => Application::APP_ID,
				'exception' => $exception,
			]);
			return $output;
		}
	}

	private function isShareApiRequest(): bool {
		return preg_match(self::SHARE_API_PATH, (string)$this->request->getPathInfo()) === 1;
	}
}
