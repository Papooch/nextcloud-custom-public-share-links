<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\CustomPublicShareLinks\Controller;

use OCA\CustomPublicShareLinks\AppInfo\Application;
use OCA\CustomPublicShareLinks\Exception\InvalidPublicAddressException;
use OCA\CustomPublicShareLinks\Model\PublicAddress;
use OCA\CustomPublicShareLinks\Service\AppSettings;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http;
use OCP\AppFramework\Http\Attribute\FrontpageRoute;
use OCP\AppFramework\Http\JSONResponse;
use OCP\IL10N;
use OCP\IRequest;

final class SettingsController extends Controller {
	public function __construct(
		IRequest $request,
		private AppSettings $settings,
		private IL10N $l10n,
	) {
		parent::__construct(Application::APP_ID, $request);
	}

	/**
	 * Admins only, which is Nextcloud's default for controllers.
	 *
	 * @return JSONResponse<Http::STATUS_OK, array{publicAddress: string}, array{}>|JSONResponse<Http::STATUS_UNPROCESSABLE_ENTITY, array{message: string}, array{}>
	 */
	#[FrontpageRoute(verb: 'PUT', url: '/settings')]
	public function save(string $publicAddress, bool $rewriteQrCodes, bool $rewriteEmails): JSONResponse {
		try {
			$validAddress = trim($publicAddress) === '' ? null : PublicAddress::fromString($publicAddress);
		} catch (InvalidPublicAddressException) {
			return new JSONResponse([
				'message' => $this->l10n->t('Enter an address such as https://share.example.com, without a user name, query or fragment.'),
			], Http::STATUS_UNPROCESSABLE_ENTITY);
		}
		$this->settings->save($validAddress, $rewriteQrCodes, $rewriteEmails);
		return new JSONResponse(['publicAddress' => $this->settings->getPublicAddressAsEntered()]);
	}
}
