<?php

declare(strict_types=1);

namespace Oksydan\Module\IsThemeCore\Core\Webp;

use Oksydan\Module\IsThemeCore\Core\Image\ImageGenerator;

class WebpGenerator
{
    protected $fileFinder;
    protected $imageGenerator;
    protected $destinationFile = '';
    protected $quality = 90;
    protected $format = 'webp';

    public function __construct(RelatedImageFileFinder $fileFinder, ImageGenerator $imageGenerator)
    {
        $this->fileFinder = $fileFinder;
        $this->imageGenerator = $imageGenerator;
    }

    public function setQuality($quality)
    {
        $this->quality = (int) $quality;

        return $this;
    }

    public function getQuality(): int
    {
        return $this->quality;
    }

    public function setFormat(string $format)
    {
        $this->format = $format;

        return $this;
    }

    public function getFormat(): string
    {
        return $this->format;
    }

    public function setDestinationFile($destinationFile)
    {
        $this->destinationFile = $destinationFile;

        return $this;
    }

    public function getDestinationFile(): string
    {
        return $this->destinationFile;
    }

    public function findRelatedFile()
    {
        return $this->fileFinder->findFile($this->getDestinationFile());
    }

    public function convertAndServe()
    {
        $sourceFile = $this->findRelatedFile();

        if (!$sourceFile || !file_exists($sourceFile)) {
            $this->serveOriginal($sourceFile);
            return;
        }

        // Try to convert
        $success = $this->imageGenerator->convertToFormat(
            $sourceFile,
            $this->destinationFile,
            $this->format,
            $this->quality
        );

        if ($success && file_exists($this->destinationFile)) {
            $this->serveImage($this->destinationFile, $this->format);
        } else {
            $this->serveOriginal($sourceFile);
        }
    }

    private function serveImage(string $path, string $format)
    {
        $mimeTypes = [
            'webp' => 'image/webp',
            'avif' => 'image/avif',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        $mimeType = $mimeTypes[$format] ?? 'image/jpeg';

        header('Content-Type: ' . $mimeType);
        header('Cache-Control: max-age=31536000, public');
        header('Vary: Accept');

        readfile($path);
    }

    private function serveOriginal(?string $path)
    {
        if ($path && file_exists($path)) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $path);
            finfo_close($finfo);

            header('Content-Type: ' . $mimeType);
            header('Cache-Control: max-age=31536000, public');

            readfile($path);
        } else {
            header('HTTP/1.0 404 Not Found');
        }
    }

    // Deprecated methods for backward compatibility
    public function setConverter($converter)
    {
        // No longer used with Imagine
        return $this;
    }

    public function getConverter(): string
    {
        return '';
    }

    public function setSharpYuv($sharpYuv)
    {
        // No longer used with Imagine
        return $this;
    }

    public function getSharpYuv(): bool
    {
        return false;
    }

    public function setDebugEnabled($debugEnabled)
    {
        // No longer used with Imagine
        return $this;
    }

    public function getDebugEnabled(): bool
    {
        return false;
    }
}
