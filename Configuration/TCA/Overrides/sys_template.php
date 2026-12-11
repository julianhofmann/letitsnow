<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

if (!defined('TYPO3')) {
    die();
}

ExtensionManagementUtility::addStaticFile(
    'letitsnow',
    'Configuration/TypoScript',
    'Let it snow: Plugin',
);
ExtensionManagementUtility::addStaticFile(
    'letitsnow',
    'Configuration/TypoScript/Frontend/',
    'Let it snow: Global',
);
