<?php
declare(strict_types=1);

namespace Portfolio\NivoraErp;

/**
 * Source-derived adaptation of the custom getMenuManipulationType helper.
 * Presentation only: never use this as an authorization check.
 */
final class MenuPreference
{
    public static function apply(array $settings, bool $compactMenu): array
    {
        if ($compactMenu) {
            $settings['category_wise_sidemenu'] = 'off';
        }

        return $settings;
    }
}
