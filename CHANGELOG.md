# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0; `infrangible/m2-backend-widget` is no longer required.
- SVG files are only allowed in the media gallery of the content editor. Version 1 allowed them in all uploads of the
  shop that do not limit the file types themselves. To allow SVG elsewhere, set `general/file/protected_extensions/svg`
  to `0` in a module of the shop.
- SVG files with scripts, event handlers, embedded documents or entities are refused. Files that were uploaded before
  are not checked.
- The class `Infrangible\CmsStorage\Block\Adminhtml\Storage\Files`, its template and its script are removed.

### Fixed

- In Magento 2.4.7 and newer, the browser refused to upload the added file types with "Disallowed file type".
- Files with an extension in upper case, such as `MANUAL.PDF`, and images with the name of an added type in their name,
  such as `picture.pdf.png`, caused an error, but stayed in the folder with a broken preview.
- The names of the files were not shown as tooltips.
- The storage page opened the gallery in the root folder, in which Magento does not allow uploads, and caused an error
  in the console of the browser. It opens in the folder `wysiwyg` now.

### Changed

- The gallery shows WebP and SVG images themselves instead of an icon.
- The icons of the other file types are loaded as static files instead of being created with a request per file.

### Added

- Translations into 24 languages and regions.
- Unit tests.
