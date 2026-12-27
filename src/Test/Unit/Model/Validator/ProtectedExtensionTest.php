<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Test\Unit\Model\Validator;

use Infrangible\CmsStorage\Model\Validator\ProtectedExtension;
use Magento\Framework\App\Config\ScopeConfigInterface;
use PHPUnit\Framework\TestCase;

/**
 * Tests the blocked extensions of the media gallery.
 */
class ProtectedExtensionTest extends TestCase
{
    /**
     * SVG is allowed, all other extensions stay blocked, also if they are configured as text.
     *
     * @return void
     */
    public function testAllowsOnlySvg(): void
    {
        foreach ([['php' => 'php', 'svg' => 'svg', 'xml' => 'xml'], 'php, SVG,xml'] as $extensions) {
            $scopeConfig = $this->createStub(ScopeConfigInterface::class);
            $scopeConfig->method('getValue')->willReturn($extensions);

            $validator = new ProtectedExtension($scopeConfig);

            $this->assertTrue($validator->isValid('svg'));
            $this->assertFalse($validator->isValid('xml'));
            $this->assertFalse($validator->isValid('PHP'));
        }
    }
}
