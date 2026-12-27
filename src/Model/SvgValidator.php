<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsStorage\Model;

use DOMAttr;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMNodeList;
use DOMXPath;

/**
 * Finds scripts and other active content in SVG files. Browsers run it if the file is opened directly.
 */
class SvgValidator
{
    /** Elements that run scripts or embed other documents. */
    private const ACTIVE_ELEMENTS = [
        'script',
        'handler',
        'listener',
        'foreignobject',
        'iframe',
        'embed',
        'object'
    ];

    /** Protocols of links and references that are allowed; addresses without a protocol are, too. */
    private const ALLOWED_ADDRESS = '#^(https?:|mailto:|tel:|data:image/(png|jpe?g|gif|webp)[;,]|[^:]*([/?\#]|$))#i';

    /**
     * Checks if the content is an SVG image without active content.
     *
     * @param string $content
     *
     * @return bool
     */
    public function isValid(string $content): bool
    {
        if (trim($content) === '') {
            return false;
        }

        $useErrors = libxml_use_internal_errors(true);

        $document = new DOMDocument();
        $isLoaded = $document->loadXML($content, LIBXML_NONET);

        libxml_clear_errors();
        libxml_use_internal_errors($useErrors);

        return $isLoaded && $document->documentElement?->localName === 'svg' && ! $this->hasEntities($document)
            && ! $this->hasActiveContent($document);
    }

    /**
     * Checks if the document defines entities, which can hide content, or loads style sheets.
     *
     * @param DOMDocument $document
     *
     * @return bool
     */
    private function hasEntities(DOMDocument $document): bool
    {
        if ($document->doctype !== null && $document->doctype->entities->length > 0) {
            return true;
        }

        return $this->query($document, '//processing-instruction()')->length > 0;
    }

    /**
     * Checks all elements and attributes of the document.
     *
     * @param DOMDocument $document
     *
     * @return bool
     */
    private function hasActiveContent(DOMDocument $document): bool
    {
        foreach ($this->query($document, '//*') as $element) {
            if ($element instanceof DOMElement && $this->isActiveElement($element)) {
                return true;
            }
        }

        foreach ($this->query($document, '//@*') as $attribute) {
            if ($attribute instanceof DOMAttr && $this->isActiveAttribute($attribute)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Checks if the element runs scripts, embeds a document, is HTML or changes a link.
     *
     * @param DOMElement $element
     *
     * @return bool
     */
    private function isActiveElement(DOMElement $element): bool
    {
        if (in_array(strtolower((string)$element->localName), self::ACTIVE_ELEMENTS, true)) {
            return true;
        }

        if ($element->namespaceURI === 'http://www.w3.org/1999/xhtml') {
            return true;
        }

        return preg_match('/^(.*:)?(href|on.*)$/i', trim($element->getAttribute('attributeName'))) === 1;
    }

    /**
     * Checks if the attribute is an event handler or an address with a protocol that is not allowed.
     *
     * @param DOMAttr $attribute
     *
     * @return bool
     */
    private function isActiveAttribute(DOMAttr $attribute): bool
    {
        $name = strtolower((string)$attribute->localName);

        if (str_starts_with($name, 'on')) {
            return true;
        }

        if ($name !== 'href' && $name !== 'src') {
            return false;
        }

        $address = (string)preg_replace('/[\x00-\x20]+/', '', $attribute->value);

        return preg_match(self::ALLOWED_ADDRESS, $address) !== 1;
    }

    /**
     * Finds nodes of the document.
     *
     * @param DOMDocument $document
     * @param string $expression
     *
     * @return DOMNodeList
     * @phpstan-return DOMNodeList<DOMNode>
     */
    private function query(DOMDocument $document, string $expression): DOMNodeList
    {
        $nodes = (new DOMXPath($document))->query($expression);

        return $nodes instanceof DOMNodeList ? $nodes : new DOMNodeList();
    }
}
