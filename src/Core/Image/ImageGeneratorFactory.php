<?php

declare(strict_types=1);

namespace Oksydan\Module\IsThemeCore\Core\Image;

use Imagine\Gd\Imagine as GdImagine;
use Imagine\Imagick\Imagine as ImagickImagine;
use Imagine\Gmagick\Imagine as GmagickImagine;
use Imagine\Image\ImagineInterface;

class ImageGeneratorFactory
{
    /**
     * Create an ImageGenerator instance with the best available Imagine driver
     *
     * @return ImageGenerator
     */
    public static function create(): ImageGenerator
    {
        $imagine = self::createImagine();
        return new ImageGenerator($imagine);
    }

    /**
     * Create the best available Imagine instance
     * Priority: Imagick > Gmagick > GD
     *
     * @return ImagineInterface
     * @throws \RuntimeException If no supported image library is available
     */
    public static function createImagine(): ImagineInterface
    {
        if (extension_loaded('imagick')) {
            return new ImagickImagine();
        }

        if (extension_loaded('gmagick')) {
            return new GmagickImagine();
        }

        if (extension_loaded('gd')) {
            return new GdImagine();
        }

        throw new \RuntimeException('No supported image library found. Please install GD, Imagick, or Gmagick extension.');
    }

    /**
     * Get the name of the currently used driver
     *
     * @return string Driver name (imagick, gmagick, or gd)
     */
    public static function getDriverName(): string
    {
        if (extension_loaded('imagick')) {
            return 'imagick';
        }

        if (extension_loaded('gmagick')) {
            return 'gmagick';
        }

        if (extension_loaded('gd')) {
            return 'gd';
        }

        return 'none';
    }

    /**
     * Check if AVIF format is supported by the current driver
     *
     * @return bool
     */
    public static function isAvifSupported(): bool
    {
        if (extension_loaded('imagick')) {
            $imagick = new \Imagick();
            return in_array('AVIF', $imagick->queryFormats());
        }

        // GD and Gmagick don't support AVIF natively
        return false;
    }

    /**
     * Check if WebP format is supported by the current driver
     *
     * @return bool
     */
    public static function isWebpSupported(): bool
    {
        if (extension_loaded('imagick')) {
            $imagick = new \Imagick();
            return in_array('WEBP', $imagick->queryFormats());
        }

        if (extension_loaded('gd')) {
            return function_exists('imagewebp');
        }

        if (extension_loaded('gmagick')) {
            // Gmagick WebP support is limited
            return false;
        }

        return false;
    }
}
