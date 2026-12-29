<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Listener;

use OCA\CustomPublicShareLinks\AppInfo\Application;
use OCA\CustomPublicShareLinks\Service\AppSettings;
use OCA\CustomPublicShareLinks\Service\ShareLinkRewriter;
use OCA\CustomPublicShareLinks\Service\ShareLinkRewriterFromSettings;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\Mail\Events\BeforeMessageSent;
use OCP\Mail\IMessage;
use Psr\Log\LoggerInterface;

/**
 * Puts the public address into the share links of outgoing emails.
 *
 * Nextcloud has no public way to read an email's text, so this uses a method of its private
 * message class. That is why the feature is off by default. If the method is gone after an
 * update, emails go out with Nextcloud's own links.
 *
 * @template-implements IEventListener<BeforeMessageSent>
 */
final class RewriteEmailLinksListener implements IEventListener {
	private bool $isFailureLogged = false;

	public function __construct(
		private AppSettings $settings,
		private ShareLinkRewriterFromSettings $rewriterFromSettings,
		private LoggerInterface $logger,
	) {
	}

	#[\Override]
	public function handle(Event $event): void {
		if (!$this->settings->shouldRewriteEmails()) {
			return;
		}
		try {
			$rewriter = $this->rewriterFromSettings->createIfAddressIsSet();
			if ($rewriter !== null) {
				$this->rewriteBodies($event->getMessage(), $rewriter);
			}
		} catch (\Throwable $exception) {
			$this->logFailureOnce($exception);
		}
	}

	private function rewriteBodies(IMessage $message, ShareLinkRewriter $rewriter): void {
		if (!method_exists($message, 'getSymfonyEmail')) {
			throw new \RuntimeException('This Nextcloud version does not let apps read the text of an email');
		}
		$email = $message->getSymfonyEmail();
		$plainBody = $email->getTextBody();
		$htmlBody = $email->getHtmlBody();

		// Both are rewritten before either is set, so a failure can't leave a half-changed email.
		$rewrittenPlainBody = is_string($plainBody) ? $rewriter->rewriteLinksInText($plainBody) : null;
		$rewrittenHtmlBody = is_string($htmlBody) ? $rewriter->rewriteLinksInText($htmlBody) : null;
		if ($rewrittenPlainBody !== null) {
			$message->setPlainBody($rewrittenPlainBody);
		}
		if ($rewrittenHtmlBody !== null) {
			$message->setHtmlBody($rewrittenHtmlBody);
		}
	}

	private function logFailureOnce(\Throwable $exception): void {
		if ($this->isFailureLogged) {
			return;
		}
		$this->isFailureLogged = true;
		$this->logger->error('Could not put the public address into an email', [
			'app' => Application::APP_ID,
			'exception' => $exception,
		]);
	}
}
