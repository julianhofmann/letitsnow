<?php

declare(strict_types=1);

use ComposerUnused\ComposerUnused\Configuration\Configuration;
use ComposerUnused\ComposerUnused\Configuration\NamedFilter;

return static function (Configuration $config): Configuration {
    // The TypoScript and static templates need the frontend, which is not used in PHP code.
    $config->addNamedFilter(NamedFilter::fromString('typo3/cms-frontend'));
    return $config;
};
