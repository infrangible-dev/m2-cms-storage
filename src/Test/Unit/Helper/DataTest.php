<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Test\Unit\Helper;

use Infrangible\CmsStorage\Helper\Data;
use PHPUnit\Framework\TestCase;

/**
 * Tests recognizing the added file types.
 */
class DataTest extends TestCase
{
    /**
     * Only the extension decides, in upper or lower case.
     *
     * @return void
     */
    public function testIsAddedFileType(): void
    {
        $helper = new Data();

        foreach (['manual.pdf', 'MANUAL.PDF', 'film.mp4', 'a.b.zip', 'logo.svg', '/media/photo.webp'] as $name) {
            $this->assertTrue($helper->isAddedFileType($name), $name);
        }

        foreach (['picture.pdf.png', 'photo.jpg', 'pdf', 'archive.zipped', ''] as $name) {
            $this->assertFalse($helper->isAddedFileType($name), $name);
        }
    }

    /**
     * SVG and WebP files are images, the other types are shown with an icon.
     *
     * @return void
     */
    public function testIsImageFileType(): void
    {
        $helper = new Data();

        $this->assertTrue($helper->isImageFileType('logo.SVG'));
        $this->assertTrue($helper->isImageFileType('photo.webp'));
        $this->assertFalse($helper->isImageFileType('manual.pdf'));
        $this->assertFalse($helper->isImageFileType('photo.jpg'));
    }
}
