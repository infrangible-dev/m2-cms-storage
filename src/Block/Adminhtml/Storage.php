<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Block\Adminhtml;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Button;
use Magento\Cms\Helper\Wysiwyg\Images;
use Magento\Cms\Model\Wysiwyg\Config;

/**
 * Shows the button that opens the media gallery.
 */
class Storage extends Template
{
    /**
     * @param Context $context
     * @param Images $imagesHelper
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(Context $context, protected Images $imagesHelper, array $data = [])
    {
        parent::__construct($context, $data);
    }

    /**
     * Returns the address of the media gallery.
     *
     * The gallery opens in the folder of the content, because Magento does not allow uploads in the root, and needs the
     * ID of a target element, although nothing can be inserted.
     *
     * @return string
     */
    public function getGalleryUrl(): string
    {
        return $this->getUrl('cms/wysiwyg_images/index', [
            'no_adding'         => 1,
            'target_element_id' => 'infrangible_cmsstorage',
            'current_tree_path' => $this->imagesHelper->idEncode(Config::IMAGE_DIRECTORY)
        ]);
    }

    /**
     * Returns the button.
     *
     * @return string
     */
    protected function _toHtml(): string
    {
        return $this->_layout->createBlock(Button::class, '', [
            'data' => [
                'label'   => __('Open Storage'),
                'type'    => 'button',
                'class'   => 'add-image plugin',
                'onclick' => sprintf('MediabrowserUtility.openDialog(\'%s\')', $this->getGalleryUrl())
            ]
        ])->toHtml();
    }
}
