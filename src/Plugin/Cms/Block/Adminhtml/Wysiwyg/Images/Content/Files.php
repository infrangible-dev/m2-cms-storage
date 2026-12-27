<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Plugin\Cms\Block\Adminhtml\Wysiwyg\Images\Content;

use Magento\Cms\Block\Adminhtml\Wysiwyg\Images\Content\Files as FilesBlock;
use Magento\Framework\DataObject;
use Magento\Framework\Escaper;

/**
 * Shows the full names of the files as tooltips, because the gallery shortens them.
 */
class Files
{
    /**
     * @param Escaper $escaper
     */
    public function __construct(protected Escaper $escaper)
    {
    }

    /**
     * Adds the name to the element of each file.
     *
     * @param FilesBlock $subject
     * @param string $result
     *
     * @return string
     */
    public function afterToHtml(FilesBlock $subject, string $result): string
    {
        $titles = [];

        /** @var DataObject $file */
        foreach ($subject->getFiles() as $file) {
            $id = sprintf('id="%s"', $this->escaper->escapeHtmlAttr($subject->getFileId($file)));

            $titles[$id] = sprintf('%s title="%s"', $id, $this->escaper->escapeHtmlAttr($subject->getFileName($file)));
        }

        return strtr($result, $titles);
    }
}
