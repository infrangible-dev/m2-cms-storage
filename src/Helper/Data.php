<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Helper;

/**
 * Recognizes the file types that the module adds to the media gallery.
 */
class Data
{
    /** File types without a preview, they are shown with an icon. */
    private const ICON_FILE_TYPES = ['mp4', 'pdf', 'zip'];

    /** Images that Magento cannot resize, but browsers can display. */
    private const IMAGE_FILE_TYPES = ['svg', 'webp'];

    /**
     * Checks if the module added the type of the file.
     *
     * @param string $fileName
     *
     * @return bool
     */
    public function isAddedFileType(string $fileName): bool
    {
        return $this->isImageFileType($fileName) || $this->isIconFileType($fileName);
    }

    /**
     * Checks if the file is an added image that browsers can display.
     *
     * @param string $fileName
     *
     * @return bool
     */
    public function isImageFileType(string $fileName): bool
    {
        return in_array($this->getFileType($fileName), self::IMAGE_FILE_TYPES, true);
    }

    /**
     * Returns the type of the file: its extension in lower case.
     *
     * @param string $fileName
     *
     * @return string
     */
    public function getFileType(string $fileName): string
    {
        $position = strrpos($fileName, '.');

        return $position === false ? '' : strtolower(substr($fileName, $position + 1));
    }

    /**
     * Checks if the file is of an added type without a preview.
     *
     * @param string $fileName
     *
     * @return bool
     */
    private function isIconFileType(string $fileName): bool
    {
        return in_array($this->getFileType($fileName), self::ICON_FILE_TYPES, true);
    }
}
