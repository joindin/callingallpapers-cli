<?php
/**
 * Copyright (c) The callingallpapers.com Developer Team
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 */

declare(strict_types=1);

namespace Callingallpapers\Parser\PapercallIo;

use Dom\Document;
use Dom\HTMLDocument;
use Dom\XPath;

/**
 * HTML documents put their elements in the XHTML namespace, so XPath
 * queries need a prefix for it: `//h:div`, not `//div`.
 */
final class Xhtml
{
    public const string NAMESPACE = 'http://www.w3.org/1999/xhtml';

    public static function load(string $file): HTMLDocument
    {
        return HTMLDocument::createFromFile($file, LIBXML_NOERROR, 'UTF-8');
    }

    public static function xpath(Document $document): XPath
    {
        $xpath = new XPath($document);
        $xpath->registerNamespace('h', self::NAMESPACE);

        return $xpath;
    }
}
