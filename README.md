# Infrangible CMS Storage

Allows MP4, PDF, SVG, WebP and ZIP files in the media gallery of the content editor and adds a page to the admin that
opens the gallery without editing any content.

## Behavior

- The file types can be uploaded in the media gallery that opens from the content editor. Magento itself only accepts
  JPG, PNG and GIF images there.
- WebP and SVG images are shown in the gallery, the other files with an icon. The full name of each file is shown as a
  tooltip.
- Inserting such a file adds its address as a directive, for example `{{media url="wysiwyg/manual.pdf"}}`, which can be
  used in a link or an image. It stays valid if the address of the shop changes.
- WebP and SVG images are stored as they are. Magento does not reduce their size during the upload like it does for the
  other images.
- **Content > Elements > Storage** opens the gallery to upload, organize and delete files.

## SVG files

SVG files can contain scripts, which browsers run if the file is opened directly. That is why Magento blocks them in all
uploads. The module only allows them in the media gallery and refuses files with:

- scripts, event handlers such as `onload`, and links that run scripts
- embedded HTML or other documents
- entities and style sheets in separate files

Some drawing programs add entities to their files. Export these as plain or optimized SVG.

SVG files stay blocked in all other uploads. Files that are already in the gallery are not checked.

## Permissions

The storage page needs the permission **Content > Elements > Storage**. The gallery itself needs Magento's permission
for the media gallery as well.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-cms-storage
bin/magento module:enable Infrangible_CmsStorage
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible CMS Storage is licensed under the MIT License - see the LICENSE file for details.
