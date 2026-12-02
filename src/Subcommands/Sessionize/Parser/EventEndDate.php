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

namespace Callingallpapers\Subcommands\Sessionize\Parser;

use DateTimeImmutable;
use DateTimeZone;
use DOMDocument;
use DOMXPath;
use InvalidArgumentException;

class EventEndDate
{
    protected $timezone;

    public function __construct(DateTimeZone $timezone)
    {
        $this->timezone = $timezone;
    }

    public function parse(DOMDocument $dom, DOMXPath $xpath) : DateTimeImmutable
    {
        // This expression does not work. It looks like the reason is the array-notation...
        //$endDate = $xpath->query('//div[contains(text()[2], "event ends")]/following-sibling::h2');
        $endDate = $xpath->query('//div[contains(text(), "event ends")]');

        if (! $endDate || $endDate->length == 0) {
            // This expression does not work. It looks like the reason is the array-notation...
            //$endDate = $xpath->query('//div[contains(text()[2], "event date")]/following-sibling::h2');
            $endDate = $xpath->query('//div[contains(text(), "event date")]');
        }
        if (! $endDate || $endDate->length == 0) {
            throw new \InvalidArgumentException('The Event does not seem to have an end date');
        }

        $endDate = $xpath->query('h2', $endDate->item(0)->parentNode);

        if (! $endDate || $endDate->length == 0) {
            throw new \InvalidArgumentException('The Event does not seem to have an end date');
        }

        $endDate = $endDate->item(0)->textContent;

        return new DateTimeImmutable($endDate, $this->timezone);
    }
}
