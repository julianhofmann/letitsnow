<?php

declare(strict_types=1);

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use Xitnelat\LetItSnow\Controller\SnowController;

if (!defined('TYPO3')) {
    die();
}

// This makes the plugin available for front-end rendering.
ExtensionUtility::configurePlugin(
    // extension name, matching the PHP namespaces (but without the vendor)
    'LetItSnow',
    // arbitrary, but unique plugin name (not visible in the BE)
    'LetItSnow',
    // all actions
    [
        SnowController::class => 'index',
    ],
    // non-cacheable actions
    [
        SnowController::class => '',
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
