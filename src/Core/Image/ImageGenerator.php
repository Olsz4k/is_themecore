<?php

declare(strict_types=1);

namespace Oksydan\Module\IsThemeCore\Core\Image;

use Imagine\Image\ImageInterface;
use Imagine\Image\ImagineInterface;
use Imagine\Image\Box;
use Imagine\Image\Point;

class ImageGenerator
{
    private ImagineInterface $imagine;
    private array $supportedFormats = ['jpg', 'jpeg', 'png', 'webp', 'avif'];

    public function __construct(ImagineInterface $imagine)
    {
        $this->imagine = $imagine;
    }

    /**
     * Generate a thumbnail with specific dimensions
     *
     * @param string $sourcePath Source image path
     * @param string $destinationPath Destination path for the thumbnail
     * @param int|null $width Target width (null to maintain aspect ratio)
     * @param int|null $height Target height (null to maintain aspect ratio)
     * @param int $quality Image quality (0-100)
     * @param string|null $format Output format (webp, avif, jpg, png)
     * @return bool Success status
     */
    public function generateThumbnail(
        string $sourcePath,
        string $destinationPath,
        ?int $width = null,
        ?int $height = null,
        int $quality = 90,
        ?string $format = null
    ): bool {
        try {
            if (!file_exists($sourcePath)) {
                return false;
            }

            $image = $this->imagine->open($sourcePath);
            $originalSize = $image->getSize();

            // Calculate dimensions maintaining aspect ratio
            if ($width && !$height) {
                $height = (int) ($originalSize->getHeight() * ($width / $originalSize->getWidth()));
            } elseif ($height && !$width) {
                $width = (int) ($originalSize->getWidth() * ($height / $originalSize->getHeight()));
            } elseif (!$width && !$height) {
                $width = $originalSize->getWidth();
                $height = $originalSize->getHeight();
            }

            $newSize = new Box($width, $height);
            $image = $image->resize($newSize, ImageInterface::FILTER_LANCZOS);

            // Determine format
            if ($format === null) {
                $format = strtolower(pathinfo($destinationPath, PATHINFO_EXTENSION));
            }

            $options = $this->getFormatOptions($format, $quality);

            // Create directory if it doesn't exist
            $dir = dirname($destinationPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $image->save($destinationPath, $options);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Convert image to WebP or AVIF format
     *
     * @param string $sourcePath Source image path
     * @param string $destinationPath Destination path
     * @param string $format Target format (webp or avif)
     * @param int $quality Image quality (0-100)
     * @return bool Success status
     */
    public function convertToFormat(
        string $sourcePath,
        string $destinationPath,
        string $format,
        int $quality = 90
    ): bool {
        try {
            if (!file_exists($sourcePath)) {
                return false;
            }

            $image = $this->imagine->open($sourcePath);
            $options = $this->getFormatOptions($format, $quality);

            // Create directory if it doesn't exist
            $dir = dirname($destinationPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $image->save($destinationPath, $options);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get format-specific options
     *
     * @param string $format Image format
     * @param int $quality Quality setting
     * @return array Options array
     */
    private function getFormatOptions(string $format, int $quality): array
    {
        $format = strtolower($format);

        switch ($format) {
            case 'webp':
                return [
                    'webp_quality' => $quality,
                    'format' => 'webp',
                ];
            case 'avif':
                return [
                    'avif_quality' => $quality,
                    'format' => 'avif',
                ];
            case 'jpg':
            case 'jpeg':
                return [
                    'jpeg_quality' => $quality,
                    'format' => 'jpeg',
                ];
            case 'png':
                return [
                    'png_compression_level' => (int) (9 - ($quality / 11)),
                    'format' => 'png',
                ];
            default:
                return ['quality' => $quality];
        }
    }

    /**
     * Check if format is supported
     *
     * @param string $format Format to check
     * @return bool
     */
    public function isFormatSupported(string $format): bool
    {
        return in_array(strtolower($format), $this->supportedFormats);
    }

    /**
     * Generate thumbnail filename with width/height suffix
     *
     * @param string $originalPath Original file path
     * @param int|null $width Width
     * @param int|null $height Height
     * @param string|null $format Output format
     * @return string Generated filename
     */
    public function generateThumbnailFilename(
        string $originalPath,
        ?int $width = null,
        ?int $height = null,
        ?string $format = null
    ): string {
        $pathInfo = pathinfo($originalPath);
        $suffix = [];

        if ($width) {
            $suffix[] = 'w' . $width;
        }
        if ($height) {
            $suffix[] = 'h' . $height;
        }

        $suffixStr = !empty($suffix) ? '-' . implode('-', $suffix) : '';
        $extension = $format ?? $pathInfo['extension'];

        return $pathInfo['dirname'] . '/' .
               $pathInfo['filename'] .
               $suffixStr .
               '.' . $extension;
    }
}
