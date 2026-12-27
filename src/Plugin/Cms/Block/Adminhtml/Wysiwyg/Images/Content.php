<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Plugin\Cms\Block\Adminhtml\Wysiwyg\Images;

use Magento\Cms\Block\Adminhtml\Wysiwyg\Images\Content as ImagesContent;
use Magento\Framework\App\RequestInterface;

/**
 * Removes the button to insert files if the gallery is opened from the storage page.
 */
class Content
{
    /**
     * @param RequestInterface $request
     */
    public function __construct(protected RequestInterface $request)
    {
    }

    /**
     * Removes the button before the buttons are displayed.
     *
     * @param ImagesContent $subject
     *
     * @return void
     */
    public function beforeGetButtonsHtml(ImagesContent $subject): void
    {
        if ($this->request->getParam('no_adding')) {
            $subject->removeButton('insert_files');
        }
    }
}
