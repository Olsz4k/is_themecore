<?php

use Oksydan\Module\IsThemeCore\Form\Settings\WebpConfiguration;

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Upgrade module to version 5.0.0
 * - Add AVIF support
 * - Migrate from webp-convert to Imagine library
 *
 * @param Is_themecore $module
 * @return bool
 */
function upgrade_module_5_0_0($module)
{
    try {
        // Add new AVIF configuration values
        Configuration::updateValue(WebpConfiguration::THEMECORE_AVIF_ENABLED, false);
        Configuration::updateValue(WebpConfiguration::THEMECORE_AVIF_QUALITY, 85);

        // Clear cache
        $module->_clearCache('*');

        return true;
    } catch (Exception $e) {
        PrestaShopLogger::addLog(
            'is_themecore upgrade to 5.0.0 failed: ' . $e->getMessage(),
            3,
            null,
            'Module',
            (int) $module->id,
            true
        );
        return false;
    }
}
