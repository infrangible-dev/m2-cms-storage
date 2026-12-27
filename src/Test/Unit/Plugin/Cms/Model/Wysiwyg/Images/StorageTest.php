<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Test\Unit\Plugin\Cms\Model\Wysiwyg\Images;

use Infrangible\CmsStorage\Helper\Data;
use Infrangible\CmsStorage\Plugin\Cms\Model\Wysiwyg\Images\Storage;
use Magento\Cms\Helper\Wysiwyg\Images;
use Magento\Cms\Model\Wysiwyg\Images\Storage as ImagesStorage;
use Magento\Framework\View\Asset\Repository;
use PHPUnit\Framework\TestCase;

/**
 * Tests the previews of the added file types.
 */
class StorageTest extends TestCase
{
    /**
     * Magento only resizes its own image types.
     *
     * @return void
     */
    public function testResizeFile(): void
    {
        $plugin = $this->createPlugin();
        $subject = $this->createStub(ImagesStorage::class);
        $proceed = fn (string $source): string => $source . '.thumb';

        $this->assertFalse($plugin->aroundResizeFile($subject, $proceed, '/media/a.PDF'));
        $this->assertFalse($plugin->aroundResizeFile($subject, $proceed, '/media/a.webp'));
        $this->assertSame('/media/a.pdf.png.thumb', $plugin->aroundResizeFile($subject, $proceed, '/media/a.pdf.png'));
    }

    /**
     * Images are shown themselves, other added types with their icon.
     *
     * @return void
     */
    public function testGetThumbnailUrl(): void
    {
        $plugin = $this->createPlugin();
        $subject = $this->createStub(ImagesStorage::class);

        $this->assertStringStartsWith(
            'https://shop/media/wysiwyg/a.svg?rand=',
            (string)$plugin->afterGetThumbnailUrl($subject, false, '/media//wysiwyg/a.svg')
        );
        $this->assertSame(
            'Infrangible_CmsStorage::images/pdf.png',
            $plugin->afterGetThumbnailUrl($subject, false, '/media/wysiwyg/a.PDF')
        );
        $this->assertSame('thumb', $plugin->afterGetThumbnailUrl($subject, 'thumb', '/media/wysiwyg/a.jpg'));
        $this->assertFalse($plugin->afterGetThumbnailUrl($subject, false, '/media/wysiwyg/a.jpg'));
    }

    /**
     * Creates the plugin for a shop with the media folder "/media/".
     *
     * @return Storage
     */
    private function createPlugin(): Storage
    {
        $imagesHelper = $this->createStub(Images::class);
        $imagesHelper->method('getStorageRoot')->willReturn('/media/');
        $imagesHelper->method('getBaseUrl')->willReturn('https://shop/media/');

        $assetRepository = $this->createStub(Repository::class);
        $assetRepository->method('getUrl')->willReturnArgument(0);

        return new Storage(new Data(), $imagesHelper, $assetRepository);
    }
}
