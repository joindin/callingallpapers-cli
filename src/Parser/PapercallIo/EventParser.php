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

namespace Callingallpapers\Parser\PapercallIo;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Parser\EventDetailParserInterface;
use Callingallpapers\Parser\EventParserInterface;
use Dom\Element;
use Dom\Node;
use InvalidArgumentException;

class EventParser implements EventParserInterface
{
    public function __construct(private EventDetailParserInterface $eventParser)
    {
    }

    public function parseEvent(Node $eventNode) : Cfp
    {
        $document = $eventNode->ownerDocument;
        if ($document === null) {
            throw new InvalidArgumentException('The event is not part of a document');
        }
        $xpath = Xhtml::xpath($document);
        $anchor = $xpath->query('.//h:h3[contains(@class,"event__title")]/h:a[last()]', $eventNode)->item(0);
        if (! $anchor instanceof Element) {
            throw new InvalidArgumentException('The event has no link to its page');
        }
        $eventPageUrl = (string) $anchor->getAttribute('href');

        $document = Xhtml::load($eventPageUrl);

        return $this->eventParser->parse($document, $eventNode, new Cfp());
    }
}
