<?php /** @noinspection PhpDeprecationInspection The constructor of Magento's uploader needs the deprecated storage. */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Model;

use Infrangible\CmsStorage\Model\Validator\ProtectedExtension;
use Magento\Framework\Exception\FileSystemException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\Driver\File;
use Magento\Framework\Validation\ValidationException;
use Magento\MediaStorage\Helper\File\Storage;
use Magento\MediaStorage\Helper\File\Storage\Database;
use Magento\MediaStorage\Model\File\Uploader as FileUploader;

/**
 * Uploads files of the media gallery: SVG files are allowed if they have no active content.
 */
class Uploader extends FileUploader
{
    /**
     * @param string $fileId
     * @param Database $coreFileStorageDb
     * @param Storage $coreFileStorage
     * @param ProtectedExtension $validator
     * @param Filesystem $filesystem
     * @param File $fileDriver
     * @param SvgValidator $svgValidator
     */
    public function __construct(
        $fileId,
        Database $coreFileStorageDb,
        Storage $coreFileStorage,
        ProtectedExtension $validator,
        Filesystem $filesystem,
        protected File $fileDriver,
        protected SvgValidator $svgValidator
    ) {
        parent::__construct($fileId, $coreFileStorageDb, $coreFileStorage, $validator, $filesystem);
    }

    /**
     * Checks the content of SVG files in addition.
     *
     * @return void
     * @throws FileSystemException
     * @throws LocalizedException
     * @throws ValidationException
     */
    protected function _validateFile(): void
    {
        parent::_validateFile();

        if (strtolower($this->getFileExtension()) !== 'svg') {
            return;
        }

        if (! $this->svgValidator->isValid($this->fileDriver->fileGetContents($this->_file['tmp_name']))) {
            throw new ValidationException(
                __('The SVG file contains scripts or other active content and cannot be uploaded.')
            );
        }
    }
}
