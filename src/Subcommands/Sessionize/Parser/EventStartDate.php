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

declare(strict_types = 1);

namespace Callingallpapers\Subcommands\Sessionize\Parser;

use DateTimeImmutable;
use DateTimeZone;
use DOMDocument;
use DOMXPath;

class EventStartDate
{
    protected $timezone;

    public function __construct(DateTimeZone $timezone)
    {
        $this->timezone = $timezone;
    }

    public function parse(DOMDocument $dom, DOMXPath $xpath) : DateTimeImmutable
    {
        // This expression does not work. It looks like the reason is the array-notation...
        //$startDate = $xpath->query('//div[contains(text()[2], "event starts")]/following-sibling::h2');
        $startDate = $xpath->query('//div[contains(., "event starts")]');

        if (! $startDate || $startDate->length == 0) {
            // This expression does not work. It looks like the reason is the array-notation...
            //$startDate = $xpath->query('//div[contains(text()[2], "event date")]/following-sibling::h2');
            $startDate = $xpath->query('//div[contains(., "event date")]');
        }
        if (! $startDate || $startDate->length == 0) {
            // This expression does not work. It looks like the reason is the array-notation...
            //$startDate = $xpath->query('//div[contains(text()[2], "event date")]/following-sibling::h2');
            $startDate = $xpath->query('//div[contains(., "planned future dates")]');
        }
        if (! $startDate || $startDate->length == 0) {
            throw new \InvalidArgumentException('The Event does not seem to have a start date-identifier');
        }

        $startDate = $xpath->query('h2', $startDate->item($startDate->length-1)->parentNode);

        if (! $startDate || $startDate->length == 0) {
            throw new \InvalidArgumentException('The Event does not seem to have a start date');
        }

        $startDate = $startDate->item(0)->textContent;

        // Make sure that with multiple start-dates separated by a comma
        // only the first one is used
        $startDate = explode(', ', $startDate);

        return new DateTimeImmutable($startDate[0], $this->timezone);
    }
}
