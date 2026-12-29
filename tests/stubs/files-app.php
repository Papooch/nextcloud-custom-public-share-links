<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files\Event;

/** The Files app is not part of the nextcloud/ocp package, so Psalm needs this to know its event. */
class LoadAdditionalScriptsEvent extends \OCP\EventDispatcher\Event {
}
