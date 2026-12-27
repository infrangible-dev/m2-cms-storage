<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Model\Validator;

use Magento\MediaStorage\Model\File\Validator\NotProtectedExtension;
use Magento\Store\Model\Store;

/**
 * Allows SVG files in the media gallery, they stay blocked in all other uploads.
 */
class ProtectedExtension extends NotProtectedExtension
{
    /**
     * Returns the blocked extensions without SVG.
     *
     * @param Store|string|int|null $store
     *
     * @return string[]
     */
    public function getProtectedFileExtensions($store = null): array
    {
        $extensions = parent::getProtectedFileExtensions($store);

        if (is_string($extensions)) {
            $extensions = explode(',', $extensions);
        }

        return array_filter(
            $extensions,
            fn (string $extension): bool => strtolower(trim($extension)) !== 'svg'
        );
    }
}
