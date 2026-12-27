<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Test\Unit\Plugin\Cms\Helper\Wysiwyg;

use Infrangible\CmsStorage\Helper\Data;
use Infrangible\CmsStorage\Plugin\Cms\Helper\Wysiwyg\Images;
use Magento\Cms\Helper\Wysiwyg\Images as ImagesHelper;
use PHPUnit\Framework\TestCase;

/**
 * Tests inserting files of the added types.
 */
class ImagesTest extends TestCase
{
    /**
     * The address of the file is inserted, Magento inserts its own image types.
     *
     * @return void
     */
    public function testGetImageHtmlDeclaration(): void
    {
        $subject = $this->createStub(ImagesHelper::class);
        $subject->method('getBaseUrl')->willReturn('https://shop/media/');
        $subject->method('getCurrentUrl')->willReturn('https://shop/media/wysiwyg/');

        $plugin = new Images(new Data());
        $proceed = fn (string $filename): string => 'image ' . $filename;

        $this->assertSame(
            '{{media url="wysiwyg/a.PDF"}}',
            $plugin->aroundGetImageHtmlDeclaration($subject, $proceed, 'a.PDF', true)
        );
        $this->assertSame(
            'image a.pdf.png',
            $plugin->aroundGetImageHtmlDeclaration($subject, $proceed, 'a.pdf.png', true)
        );
    }
}
