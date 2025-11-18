<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/config.inc.php';
require_once __DIR__ . '/is_themecore.php';

use Oksydan\Module\IsThemeCore\Core\Image\ImageGeneratorFactory;
use Oksydan\Module\IsThemeCore\Core\Webp\RelatedImageFileFinder;
use Oksydan\Module\IsThemeCore\Core\Webp\WebpGenerator;
use Oksydan\Module\IsThemeCore\Form\Settings\WebpConfiguration;

// Get requested format (webp or avif)
$format = isset($_GET['format']) ? $_GET['format'] : 'webp';
$format = in_array($format, ['webp', 'avif']) ? $format : 'webp';

// Determine quality based on format
if ($format === 'avif') {
    $quality = (int) Configuration::get(WebpConfiguration::THEMECORE_AVIF_QUALITY);
} else {
    $quality = (int) Configuration::get(WebpConfiguration::THEMECORE_WEBP_QUALITY);
}

// Create generator
$imageGenerator = ImageGeneratorFactory::create();
$webpGenerator = new WebpGenerator(new RelatedImageFileFinder(), $imageGenerator);

$webpGenerator->setDestinationFile($_GET['source']);
$webpGenerator->setQuality($quality);
$webpGenerator->setFormat($format);
$webpGenerator->convertAndServe();
exit;
