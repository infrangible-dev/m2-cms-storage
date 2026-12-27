<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Plugin\Cms\Model\Wysiwyg\Images;

use Infrangible\CmsStorage\Helper\Data;
use Magento\Cms\Helper\Wysiwyg\Images;
use Magento\Cms\Model\Wysiwyg\Images\Storage as ImagesStorage;
use Magento\Framework\View\Asset\Repository;

/**
 * Shows the added file types in the media gallery without resizing them, which Magento cannot.
 */
class Storage
{
    /**
     * @param Data $cmsStorageHelper
     * @param Images $imagesHelper
     * @param Repository $assetRepository
     */
    public function __construct(
        protected Data $cmsStorageHelper,
        protected Images $imagesHelper,
        protected Repository $assetRepository
    ) {
    }

    /**
     * Does not create a preview of the added file types.
     *
     * @param ImagesStorage $subject
     * @param callable $proceed
     * @param string $source
     * @param bool $keepRatio
     *
     * @return bool|string
     * @noinspection PhpUnusedParameterInspection
     */
    public function aroundResizeFile(
        ImagesStorage $subject,
        callable $proceed,
        $source,
        $keepRatio = true
    ): bool|string {
        return $this->cmsStorageHelper->isAddedFileType($source) ? false : $proceed($source, $keepRatio);
    }

    /**
     * Returns the address of the image itself or the icon of the file type.
     *
     * @param ImagesStorage $subject
     * @param bool|string $result
     * @param string|null $filePath
     *
     * @return bool|string
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetThumbnailUrl(ImagesStorage $subject, bool|string $result, $filePath): bool|string
    {
        $filePath = (string)$filePath;

        if (! $this->cmsStorageHelper->isAddedFileType($filePath)) {
            return $result;
        }

        $storageRoot = $this->imagesHelper->getStorageRoot();

        if ($this->cmsStorageHelper->isImageFileType($filePath) && str_starts_with($filePath, $storageRoot)) {
            return sprintf(
                '%s/%s?rand=%d',
                rtrim($this->imagesHelper->getBaseUrl(), '/'),
                ltrim(substr($filePath, strlen($storageRoot)), '/'),
                time()
            );
        }

        return $this->assetRepository->getUrl(
            sprintf('Infrangible_CmsStorage::images/%s.png', $this->cmsStorageHelper->getFileType($filePath))
        );
    }
}
