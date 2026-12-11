<?php

declare(strict_types=1);

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

if (!defined('TYPO3')) {
    die();
}

// This makes the plugin selectable in the BE (as a content element type).
ExtensionUtility::registerPlugin(
    // extension name, matching the PHP namespaces (but without the vendor)
    'LetItSnow',
    // arbitrary, but unique plugin name (not visible in the BE)
    'LetItSnow',
    // plugin title, as visible in the drop-down in the BE
    'LLL:EXT:letitsnow/Resources/Private/Language/locallang.xlf:plugin.letitsnow_index',
    // the icon visible in the drop-down in the BE
    'EXT:letitsnow/Resources/Public/Icons/Extension.svg',
);
