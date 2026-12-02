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

namespace Callingallpapers\Parser\ConfsTech;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Service\GeolocationService;
use Callingallpapers\Service\TimezoneService;
use DateTimeImmutable;
use DateTimeZone;

class ConferenceParser
{
    private $geolocation;

    private $timezone;

    public function __construct(
        GeolocationService $geolocation,
        TimezoneService $timezone
    ) {
        $this->geolocation = $geolocation;
        $this->timezone    = $timezone;
    }

    public function __invoke(array $conference) : Cfp
    {
        $cfp = new Cfp();
        if (isset($conference['city'])) {
            $cfp->location = $conference['city'];
        }

        if (isset($conference['country'])) {
            $geolocation = $this->geolocation->getLocationForAddress(
                $conference['country'] . ', ' . $cfp->location
            );

            $cfp->latitude = $geolocation->getLatitude();
            $cfp->longitude = $geolocation->getLongitude();

            $cfp->timezone = $this->timezone->getTimezoneForLocation(
                $cfp->latitude,
                $cfp->longitude
            );
        }

        $cfp->conferenceName = $conference['name'];
        $cfp->eventStartDate = new DateTimeImmutable(
            $conference['startDate'] . ' 08:00:00',
            new DateTimeZone($cfp->timezone)
        );
        if (! isset($conference['endDate'])) {
            $conference['endDate'] = $conference['startDate'];
        }
        $cfp->eventEndDate = new DateTimeImmutable(
            $conference['endDate'] . ' 17:00:00',
            new DateTimeZone($cfp->timezone)
        );

        $cfp->dateEnd = new DateTimeImmutable(
            $conference['cfpEndDate'] . ' 23:59:59',
            new DateTimeZone($cfp->timezone)
        );

        $cfp->conferenceUri = $conference['url'];
        $cfp->uri = $conference['url'];
        if (isset($conference['cfpUrl'])) {
            $cfp->uri = $conference['cfpUrl'];
        }

        return $cfp;
    }
}
