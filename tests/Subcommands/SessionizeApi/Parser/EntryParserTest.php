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

namespace CallingallpapersTest\Cli\Subcommands\SessionizeApi\Parser;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Subcommands\SessionizeApi\Parser\EntryParser;
use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(EntryParser::class)]
#[UsesClass(Cfp::class)]
final class EntryParserTest extends TestCase
{
    public function testItMapsAnEvent(): void
    {
        $cfp = new EntryParser()->parse($this->event('48.137,11.575'));

        $zone = new DateTimeZone('Europe/Berlin');
        self::assertSame('PHP Conference', $cfp->conferenceName);
        self::assertSame('https://conference.example.org', $cfp->conferenceUri);
        self::assertSame('https://sessionize.com/php-conference', $cfp->uri);
        self::assertSame('Munich, Germany', $cfp->location);
        self::assertSame(48.137, $cfp->latitude);
        self::assertSame(11.575, $cfp->longitude);
        self::assertSame('Europe/Berlin', $cfp->timezone);
        self::assertEquals(
            new DateTimeImmutable('2027-03-31 23:59', $zone),
            $cfp->dateEnd
        );
        self::assertEquals(
            new DateTimeImmutable('2027-01-01 00:00', $zone),
            $cfp->dateStart
        );
        self::assertEquals(
            new DateTimeImmutable('2027-06-01', $zone),
            $cfp->eventStartDate
        );
        self::assertEquals(
            new DateTimeImmutable('2027-06-02', $zone),
            $cfp->eventEndDate
        );
    }

    public function testInvalidCoordinatesAreIgnored(): void
    {
        $cfp = new EntryParser()->parse($this->event('somewhere'));

        self::assertSame(0.0, $cfp->latitude);
        self::assertSame(0.0, $cfp->longitude);
    }

    /**
     * @return array{
     *      eventId: int,
     *      name: string,
     *      organizer: string,
     *      website: string,
     *      cfpLink: string,
     *      isTest: bool,
     *      isOnline: bool,
     *      isUserGroup: bool,
     *      expensesCovered: array{
     *          conferenceFee: bool,
     *          accommodation: bool,
     *          travel: bool
     *      },
     *      eventDates: array{start: string, end: string},
     *      cfpDates: array{
     *          startUtc: string,
     *          endUtc: string,
     *          start: string,
     *          end: string
     *      },
     *      timezone: array{iana: string, windows: string},
     *      location: array{
     *          full: string,
     *          city: string,
     *          state: string,
     *          country: string,
     *          coordinates: string
     *      },
     *      links: array{
     *          twitter: string,
     *          linkedIn: null,
     *          facebook: string,
     *          instagram: string,
     *      }
     *  }
     */
    private function event(string $coordinates): array
    {
        return [
            'eventId' => 1,
            'name' => 'PHP Conference',
            'organizer' => 'PHP Community',
            'website' => 'https://conference.example.org',
            'cfpLink' => 'https://sessionize.com/php-conference',
            'isTest' => false,
            'isOnline' => false,
            'isUserGroup' => false,
            'expensesCovered' => [
                'conferenceFee' => true,
                'accommodation' => false,
                'travel' => false,
            ],
            'eventDates' => ['start' => '2027-06-01', 'end' => '2027-06-02'],
            'cfpDates' => [
                'startUtc' => '2026-12-31T23:00:00Z',
                'endUtc' => '2027-03-31T21:59:00Z',
                'start' => '2027-01-01T00:00:00',
                'end' => '2027-03-31T23:59:00',
            ],
            'timezone' => [
                'iana' => 'Europe/Berlin',
                'windows' => 'W. Europe Standard Time',
            ],
            'location' => [
                'full' => 'Munich, Germany',
                'city' => 'Munich',
                'state' => 'Bavaria',
                'country' => 'Germany',
                'coordinates' => $coordinates,
            ],
            'links' => [
                'twitter' => '',
                'linkedIn' => null,
                'facebook' => '',
                'instagram' => '',
            ],
        ];
    }
}
