<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Plugin\Cms\Helper\Wysiwyg;

use Infrangible\CmsStorage\Helper\Data;
use Magento\Cms\Helper\Wysiwyg\Images as ImagesHelper;

/**
 * Inserts the address of files of the added types instead of an image.
 */
class Images
{
    /**
     * @param Data $cmsStorageHelper
     */
    public function __construct(protected Data $cmsStorageHelper)
    {
    }

    /**
     * Returns the directive with the address of the file.
     *
     * @param ImagesHelper $subject
     * @param callable $proceed
     * @param string $filename
     * @param bool $renderAsTag
     *
     * @return string
     */
    public function aroundGetImageHtmlDeclaration(
        ImagesHelper $subject,
        callable $proceed,
        $filename,
        $renderAsTag = false
    ): string {
        if (! $this->cmsStorageHelper->isAddedFileType($filename)) {
            return $proceed($filename, $renderAsTag);
        }

        $mediaPath = str_replace($subject->getBaseUrl(), '', $subject->getCurrentUrl() . $filename);

        return sprintf('{{media url="%s"}}', $mediaPath);
    }
}
