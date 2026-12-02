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

namespace Callingallpapers\Subcommands\SessionizeApi\Parser;

use Callingallpapers\Entity\Cfp;
use DateTimeImmutable;
use DateTimeZone;
use Exception;

class EntryParser
{
    /**
     * @param array{
     *      eventId: int,
     *      name: string,
     *      organizer: string,
     *      website: string,
     *      cfpLink: string,
     *      isTest: boolean,
     *      isOnline: boolean,
     *      isUserGroup: boolean,
     *      expensesCovered: array{
     *          conferenceFee: boolean,
     *          accommodation: boolean,
     *          travel: boolean
     *      },
     *      eventDates: array{
     *          start: string,
     *          end: string
     *      },
     *      cfpDates: array{
     *          startUtc: string,
     *          endUtc: string,
     *          start: string,
     *          end: string
     *      },
     *      timezone: array{
     *          iana: string,
     *          windows: string
     *      },
     *      location: null|array{
     *          full?: string,
     *          city?: string,
     *          state?: string,
     *          country?: string,
     *          coordinates?: string|null
     *      },
     *      links: array{
     *          twitter: string,
     *          linkedIn: null,
     *          facebook: string,
     *          instagram: string,
     *      }
     *  } $event
     * @return Cfp
     * @throws Exception
     */
    public function parse(array $event): Cfp
    {
        $cfp = new Cfp();

        try {
            $cfp->location = $event['location']['full']??'';
            $coordinates = explode(',', $event['location']['coordinates'] ?? '');
            if (count($coordinates) === 2
                && is_numeric($coordinates[0])
                && is_numeric($coordinates[1])
            ) {
                $cfp->latitude = (float) $coordinates[0];
                $cfp->longitude = (float) $coordinates[1];
            }
            $cfp->timezone = $event['timezone']['iana'];

            $timezone = new DateTimeZone($cfp->timezone);

            $cfp->dateEnd = new DateTimeImmutable($event['cfpDates']['end'], $timezone);
            $cfp->dateStart = new DateTimeImmutable($event['cfpDates']['start'], $timezone);

            $cfp->uri = $event['cfpLink'];
            $cfp->conferenceName = $event['name'];

            $cfp->conferenceUri  = $event['website'];

            $cfp->eventEndDate = new DateTimeImmutable($event['eventDates']['end'], $timezone);
            $cfp->eventStartDate = new DateTimeImmutable($event['eventDates']['start'], $timezone);

            return $cfp;
        } catch (Exception $e) {
            throw $e;
        }
    }
}
