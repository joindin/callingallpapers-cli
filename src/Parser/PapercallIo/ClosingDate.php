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
use DateTimeImmutable;
use DateTimeZone;
use Dom\HTMLDocument;
use Dom\Node;
use InvalidArgumentException;

class ClosingDate implements EventDetailParserInterface
{
    protected DateTimeZone $timezone;

    public function __construct(string $timezone = 'UTC')
    {
        $this->timezone = new DateTimeZone($timezone);
    }

    public function parse(HTMLDocument $dom, Node $node, Cfp $cfp) : Cfp
    {
        $timezone = $this->timezone;
        if ($cfp->timezone) {
            $timezone = new DateTimeZone($cfp->timezone);
        }
        $document = $node->ownerDocument;
        if ($document === null) {
            throw new InvalidArgumentException('The CfP does not seem to have a closing date');
        }
        $closingDate = Xhtml::xpath($document)->query(".//h:time/@datetime", $node);
        if ($closingDate->length == 0) {
            throw new InvalidArgumentException('The CfP does not seem to have a closing date');
        }

        $closingDate = (string) $closingDate->item(0)?->textContent;

        $cfp->dateEnd = new DateTimeImmutable($closingDate);
        $cfp->dateEnd = $cfp->dateEnd->setTimezone($timezone);

        return $cfp;
    }
}
