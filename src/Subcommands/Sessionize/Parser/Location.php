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

use DOMDocument;
use DOMXPath;

class Location
{
    public function parse(DOMDocument $dom, DOMXPath $xpath) : string
    {
        // This expression does not work. It looks like the reason is the array-notation...
        //$locations = $xpath->query('//div[contains(text()[2], "location")]/following-sibling::h2/span');
        $locationMarker = $xpath->query("//div[contains(., 'location')]");
        if (! $locationMarker || $locationMarker->length == 0) {
            throw new \InvalidArgumentException('The Event does not seem to have a locationMarker');
        }

        $locations = $xpath->query('.//h2/span', $locationMarker->item(0)->parentNode);

        if (! $locations || $locations->length == 0) {
            throw new \InvalidArgumentException('The Event does not seem to have a location');
        }
        $locationArray = [];
        foreach ($locations as $item) {
            $location = trim($item->textContent);
            if ($location === '') {
                continue;
            }

            return $location;

            $locationArray[] = $location;
        }

        return implode(', ', array_unique($locationArray));
    }
}
