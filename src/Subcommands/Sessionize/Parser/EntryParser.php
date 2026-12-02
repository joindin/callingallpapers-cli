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

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Service\ServiceContainer;
use Callingallpapers\Service\TimezoneService;
use DateTimeZone;
use DOMDocument;
use DOMXPath;
use Exception;
use GuzzleHttp\Client;
use InvalidArgumentException;
use Throwable;

class EntryParser
{
    private $cfp;
    
    private $timezoneService;

    private $geolocationService;

    public function __construct(Cfp $cfp, ServiceContainer $container)
    {
        $this->cfp = $cfp;
        $this->timezoneService = $container->getTimezoneService();
        $this->geolocationService = $container->getGeolocationService();
    }

    public function parse($uri): Cfp
    {
        $cfp = clone($this->cfp);
        try {
            $dom = new DOMDocument('1.0', 'UTF-8');

            $content = file_get_contents($uri);
            $content = mb_convert_encoding($content, 'UTF-8');
            $content = preg_replace('/\<!DOCTYPE[^\>]*?\>/im', '', $content);

            $dom->loadHTML(
                '<?xml version="1.0" encoding="UTF-8" ?>' . $content,
                LIBXML_NOBLANKS ^ LIBXML_NOERROR ^ LIBXML_NOENT
            );
            $dom->preserveWhiteSpace = false;

            $xpath = new DOMXPath($dom);

            $eventLocation = new Location();
            $cfp->location = $eventLocation->parse($dom, $xpath);

            try {
                $location = $this->geolocationService->getLocationForAddress($cfp->location);
                $cfp->latitude = $location->getLatitude();
                $cfp->longitude = $location->getLongitude();
                $timezone = $this->timezoneService->getTimezoneForLocation($location->getLatitude(), $location->getLongitude());
            } catch (\UnexpectedValueException $e) {
                error_log($e->getMessage());
            }
            $cfp->timezone = $timezone;

            $timezone = new DateTimeZone($cfp->timezone);

            $closingDateParser = new ClosingDate($timezone);
            $cfp->dateEnd = $closingDateParser->parse($dom, $xpath);

            $descriptionParser = new Description();
            $cfp->description = $descriptionParser->parse($dom, $xpath);

            $openingDateParser = new OpeningDate($timezone);
            try {
                $cfp->dateStart = $openingDateParser->parse($dom, $xpath);
            } catch (Exception $e) {
            }

            $cfp->uri = $uri;

            $confNameParser = new EventName();
            $cfp->conferenceName = $confNameParser->parse($dom, $xpath);

            $confUriParser = new EventUri();
            $cfp->conferenceUri  = $confUriParser->parse($dom, $xpath);

            $eventStartDate = new EventStartDate($timezone);
            $cfp->eventStartDate = $eventStartDate->parse($dom, $xpath);

            try {
                $eventEndDate      = new EventEndDate($timezone);
                $cfp->eventEndDate = $eventEndDate->parse($dom, $xpath);
            } catch (InvalidArgumentException $e) {
                $cfp->eventEndDate = $cfp->eventStartDate;
            }

            try {
                $iconUri = new IconUri($uri);
                $cfp->iconUri = $iconUri->parse($dom, $xpath);
            } catch (Throwable $e) {
                $cfp->iconUri = '';
            }

            return $cfp;
        } catch (Exception $e) {
            throw $e;
        }
    }
}
