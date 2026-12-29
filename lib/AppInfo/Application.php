<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\AppInfo;

use OCA\CustomPublicShareLinks\Middleware\RewriteShareApiLinksMiddleware;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;

final class Application extends App implements IBootstrap {
	public const APP_ID = 'custom_public_share_links';

	public function __construct() {
		parent::__construct(self::APP_ID);
	}

	#[\Override]
	public function register(IRegistrationContext $context): void {
		// Global, because the share API belongs to another app (files_sharing).
		$context->registerMiddleware(RewriteShareApiLinksMiddleware::class, true);
	}

	#[\Override]
	public function boot(IBootContext $context): void {
	}
}
