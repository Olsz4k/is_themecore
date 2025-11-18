# Upgrade Guide to Version 5.0.0

## Overview

Version 5.0.0 brings major improvements to the is_themecore module:

- **PrestaShop 9 Compatibility**: Updated for PrestaShop 9.x
- **PHP 8.1+ Required**: Minimum PHP version increased to 8.1.0
- **Imagine Library**: Migrated from webp-convert to Imagine library for better image processing
- **AVIF Support**: Added support for modern AVIF image format
- **Thumbnail Generator**: New Smarty function for generating responsive images

## Breaking Changes

### PHP Version
- **Old**: PHP 7.1+
- **New**: PHP 8.1+

### PrestaShop Version
- **Old**: PrestaShop 8.0+
- **New**: PrestaShop 9.0+

### Dependencies
- **Removed**: `rosell-dk/webp-convert`
- **Added**: `imagine/imagine`

## New Features

### 1. AVIF Image Format Support

AVIF is a modern image format that provides better compression than WebP while maintaining high quality.

**Configuration**:
- `THEMECORE_AVIF_ENABLED`: Enable/disable AVIF support
- `THEMECORE_AVIF_QUALITY`: AVIF quality (0-100, default: 85)

**Usage in templates**:
```smarty
{images_block avifEnabled=true webpEnabled=true}
  <img src="image.jpg" alt="My image" />
{/images_block}
```

This will generate:
```html
<picture>
  <source type="image/avif" srcset="image.avif">
  <source type="image/webp" srcset="image.webp">
  <img src="image.jpg" alt="My image">
</picture>
```

### 2. Thumbnail Generator Function

Generate multiple image sizes on-the-fly using the new `generateThumb` Smarty function.

**Syntax**:
```smarty
{generateThumb src=$imageUrl w=400 h=300 format='webp' quality=90}
```

**Parameters**:
- `src` (required): Source image URL or path
- `w`: Width in pixels (optional)
- `h`: Height in pixels (optional)
- `format`: Output format - jpg, png, webp, avif (optional, defaults to source format)
- `quality`: Image quality 0-100 (optional, default: 90)

**Examples**:

Simple width resize:
```smarty
<img src="{generateThumb src=$product.cover.large.url w=400}">
```

Responsive images with srcset:
```smarty
<img
  srcset="
    {generateThumb src=$image.large.url w=400} 400w,
    {generateThumb src=$image.large.url w=800} 800w,
    {generateThumb src=$image.large.url w=1200} 1200w
  "
  sizes="(max-width: 768px) 100vw, 50vw"
  src="{generateThumb src=$image.large.url w=800}"
  alt="{$image.legend}"
/>
```

Multiple formats for modern browsers:
```smarty
<picture>
  <source
    type="image/avif"
    srcset="
      {generateThumb src=$image.url w=400 format='avif'} 400w,
      {generateThumb src=$image.url w=800 format='avif'} 800w
    "
  />
  <source
    type="image/webp"
    srcset="
      {generateThumb src=$image.url w=400 format='webp'} 400w,
      {generateThumb src=$image.url w=800 format='webp'} 800w
    "
  />
  <img
    srcset="
      {generateThumb src=$image.url w=400} 400w,
      {generateThumb src=$image.url w=800} 800w
    "
    src="{generateThumb src=$image.url w=800}"
    alt="{$image.legend}"
  />
</picture>
```

### 3. Imagine Library Integration

The module now uses the powerful Imagine library for image processing. This provides:

- Better performance
- More format support (AVIF, WebP, PNG, JPEG)
- Multiple backend support (Imagick, GD, Gmagick)
- Automatic backend selection

**Backend Priority**:
1. Imagick (best quality and format support)
2. Gmagick
3. GD (fallback)

**AVIF Support Requirements**:
- Imagick extension with AVIF support (requires libavif)
- Note: GD and Gmagick don't support AVIF

**Checking format support**:
```php
use Oksydan\Module\IsThemeCore\Core\Image\ImageGeneratorFactory;

$avifSupported = ImageGeneratorFactory::isAvifSupported();
$webpSupported = ImageGeneratorFactory::isWebpSupported();
$driver = ImageGeneratorFactory::getDriverName(); // imagick, gmagick, or gd
```

## Migration Steps

### 1. Update Server Requirements

Ensure your server meets the new requirements:
- PHP 8.1 or higher
- PrestaShop 9.0 or higher
- Recommended: Imagick extension with AVIF support

### 2. Update Dependencies

```bash
cd modules/is_themecore
composer update --no-dev --optimize-autoloader
```

### 3. Upgrade Module

1. Upload new module files
2. Go to Module Manager
3. Upgrade the module
4. The upgrade script will automatically add AVIF configuration

### 4. Configure New Settings

Go to module configuration and:
- Enable AVIF if your server supports it
- Adjust AVIF quality (recommended: 85)
- Test image generation

### 5. Update Templates (Optional)

Update your templates to take advantage of new features:

**Before**:
```smarty
<img src="{$product.cover.large.url}" alt="{$product.name}">
```

**After** (with responsive images):
```smarty
<img
  srcset="
    {generateThumb src=$product.cover.large.url w=400} 400w,
    {generateThumb src=$product.cover.large.url w=800} 800w,
    {$product.cover.large.url} 1200w
  "
  sizes="(max-width: 768px) 100vw, 50vw"
  src="{generateThumb src=$product.cover.large.url w=800}"
  alt="{$product.name}"
/>
```

## Performance Tips

1. **Enable AVIF for best compression**: AVIF typically achieves 30-50% better compression than WebP
2. **Use appropriate quality settings**:
   - AVIF: 80-85 (default: 85)
   - WebP: 85-90 (default: 90)
3. **Implement lazy loading**: Use loading="lazy" attribute on images
4. **Use srcset for responsive images**: Serve appropriate image sizes for different screen sizes

## Troubleshooting

### AVIF images not generating

Check if Imagick is installed with AVIF support:
```bash
php -r "echo extension_loaded('imagick') ? 'Imagick installed' : 'Imagick not found'; echo PHP_EOL;"
php -r "\$i = new Imagick(); print_r(\$i->queryFormats('AVIF'));"
```

### Thumbnails not being created

1. Check write permissions on image directories
2. Verify source image exists
3. Check PHP error logs
4. Ensure GD, Imagick, or Gmagick extension is installed

### Performance issues

1. Consider pre-generating common thumbnail sizes during image upload
2. Use a CDN for serving images
3. Enable browser caching for generated images
4. Consider using a reverse proxy cache (Varnish, nginx)

## Support

For issues and questions:
- GitHub: https://github.com/Oksydan/is_themecore
- Author: Igor Stępień (igor@istpien.dev)
