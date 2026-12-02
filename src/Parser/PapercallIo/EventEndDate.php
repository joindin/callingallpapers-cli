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

class EventEndDate implements EventDetailParserInterface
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


        $xpath = Xhtml::xpath($dom);
        $titlePath = $xpath->query("//h:h1[contains(@class, 'subheader__subtitle')]");

        if ($titlePath->length == 0) {
            return $cfp;
        }

        $locationTimeString = trim((string) $titlePath->item(0)?->textContent);
        $locationTime = explode(PHP_EOL, $locationTimeString);

        if (! isset($locationTime[1])) {
            return $cfp;
        }

        $dates = explode(',', $locationTime[1]);
        if (count($dates) % 2  !== 0) {
            return $cfp;
        }

        $datestring = $dates[0] . ', ' . $dates[1];

        if (count($dates) >= 4) {
            $datestring = $dates[2] . ', ' . $dates[3];
        }

        $endDate = new DateTimeImmutable($datestring . ' 00:00:00', $timezone);
        $cfp->eventEndDate = $endDate;

        return $cfp;
    }
}
