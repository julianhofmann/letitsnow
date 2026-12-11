<?php

declare(strict_types=1);

namespace Xitnelat\LetItSnow\Updates;

use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate;

/**
 * Migrates the plugin from a "list" content element with a list_type to its own content element type.
 */
#[UpgradeWizard('letitsnowPluginToContentElementUpdate')]
final class PluginToContentElementUpdate extends AbstractListTypeToCTypeUpdate
{
    public function getTitle(): string
    {
        return 'Migrate the "Let it snow!" plugin to a content element';
    }

    public function getDescription(): string
    {
        return 'The "Let it snow!" plugin is registered as its own content element type. '
            . 'This migrates existing plugin records and backend user group permissions.';
    }

    /**
     * @return array<string, string> list_type => CType
     */
    protected function getListTypeToCTypeMapping(): array
    {
        return [
            'letitsnow_letitsnow' => 'letitsnow_letitsnow',
        ];
    }
}
