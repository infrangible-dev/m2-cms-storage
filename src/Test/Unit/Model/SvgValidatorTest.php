<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Test\Unit\Model;

use Infrangible\CmsStorage\Model\SvgValidator;
use PHPUnit\Framework\TestCase;

/**
 * Tests finding active content in SVG files.
 */
class SvgValidatorTest extends TestCase
{
    /**
     * Images with styles, links, references and embedded pictures are allowed.
     *
     * @return void
     */
    public function testAllowsImages(): void
    {
        $contents = [
            '<rect width="10" height="10"/>',
            '<style>.a { fill: red }</style><g id="b" class="a"/><use xlink:href="#b"/>',
            '<a href="https://www.example.com/"><text>Text</text></a><a href="/page:1"><text>Text</text></a>',
            '<image xlink:href="data:image/png;base64,AAAA"/>',
            '<rect><animate attributeName="opacity" values="0;1"/></rect>'
        ];

        foreach ($contents as $content) {
            $this->assertTrue($this->isValid($content), $content);
        }
    }

    /**
     * Scripts, event handlers, embedded documents and links that run scripts are refused.
     *
     * @return void
     */
    public function testRefusesActiveContent(): void
    {
        $contents = [
            '<script>alert(1)</script>',
            '<x:script xmlns:x="http://www.w3.org/2000/svg">alert(1)</x:script>',
            '<rect onclick="alert(1)"/>',
            '<foreignObject/>',
            '<body xmlns="http://www.w3.org/1999/xhtml"/>',
            '<a href="javascript:alert(1)"/>',
            '<a xlink:href=" java&#10;script:alert(1)"/>',
            '<image href="data:image/svg+xml;base64,AAAA"/>',
            '<a href="data:text/html,x"/>',
            '<a><set attributeName="xlink:href" to="javascript:alert(1)"/></a>',
            '<rect><set attributeName="onclick" to="alert(1)"/></rect>'
        ];

        foreach ($contents as $content) {
            $this->assertFalse($this->isValid($content), $content);
        }
    }

    /**
     * Other documents, broken files, entities and style sheets are refused.
     *
     * @return void
     */
    public function testRefusesOtherDocuments(): void
    {
        $validator = new SvgValidator();

        $this->assertFalse($validator->isValid(''));
        $this->assertFalse($validator->isValid('<page/>'));
        $this->assertFalse($validator->isValid('<svg><rect></svg>'));
        $this->assertFalse($validator->isValid('<!DOCTYPE svg [<!ENTITY a "b">]><svg>&a;</svg>'));
        $this->assertFalse($validator->isValid('<?xml-stylesheet type="text/xsl" href="a.xsl"?><svg/>'));
    }

    /**
     * Checks an SVG image with the content.
     *
     * @param string $content
     *
     * @return bool
     */
    private function isValid(string $content): bool
    {
        return (new SvgValidator())->isValid(
            '<?xml version="1.0"?><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">'
            . $content . '</svg>'
        );
    }
}
