<?php
/**
 * This code is licensed under AGPLv3 license or Afterlogic Software License
 * if commercial version of the product was purchased.
 * For full statements of the licenses see LICENSE-AFTERLOGIC and LICENSE-AGPL3 files.
 */

namespace Aurora\Modules\FilesZipFolder;

use Aurora\System\SettingsProperty;

/**
 * @property bool $Disabled
 * @property int $MaxUncompressedFileSizeMb
 */

class Settings extends \Aurora\System\Module\Settings
{
    protected function initDefaults()
    {
        $this->aContainer = [
            "Disabled" => new SettingsProperty(
                false,
                "bool",
                null,
                "Setting to true disables the module",
            ),
            "MaxUncompressedFileSizeMb" => new SettingsProperty(
                100,
                "int",
                null,
                "Maximum uncompressed size of a ZIP entry in MiB. A non-positive value disables reading entries.",
            ),
        ];
    }
}
