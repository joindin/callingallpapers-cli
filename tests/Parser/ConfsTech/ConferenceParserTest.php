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

namespace CallingallpapersTest\Cli\Parser\ConfsTech;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Entity\Geolocation;
use Callingallpapers\Parser\ConfsTech\ConferenceParser;
use Callingallpapers\Service\GeolocationService;
use Callingallpapers\Service\TimezoneService;
use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

#[CoversClass(ConferenceParser::class)]
#[UsesClass(Cfp::class)]
#[UsesClass(Geolocation::class)]
class ConferenceParserTest extends TestCase
{
    private TimezoneService&Stub $timezone;

    private GeolocationService&Stub $geolocation;

    /** @var ConferenceParser */
    private $conferenceParser;

    public function setup(): void
    {
        $this->timezone = $this->createStub(TimezoneService::class);
        $this->geolocation = $this->createStub(GeolocationService::class);

        $this->conferenceParser = new ConferenceParser(
            $this->geolocation,
            $this->timezone
        );

        parent::setup();
    }

    public function testInvokation()
    {
        $array = [
            "name"       => "PHPBenelux Conference",
            "url"        => "https://conference.phpbenelux.eu/2018",
            "startDate"  => "2018-01-26",
            "endDate"    => "2018-01-27",
            "city"       => "Antwerp",
            "country"    => "Belgium",
            "twitter"    => "@phpbenelux",
            "cfpEndDate" => "2018-04-15",
            "cfpUrl"     => "https://cfp.southeastphp.com"
        ];

        $this->timezone->method('getTimezoneForLocation')->willReturn('Europe/Berlin');
        $this->geolocation->method('getLocationForAddress')->willReturn(new Geolocation(20, 10));

        $cfp = ($this->conferenceParser)($array);

        $startDate = new DateTimeImmutable(
            $array['startDate'] . ' 08:00:00',
            new DateTimeZone('Europe/Berlin')
        );

        $endDate = new DateTimeImmutable(
            $array['endDate'] . ' 17:00:00',
            new DateTimeZone('Europe/Berlin')
        );

        $cfpEndDate = new DateTimeImmutable(
            $array['cfpEndDate'] . ' 23:59:59',
            new DateTimeZone('Europe/Berlin')
        );

        self::assertInstanceOf(Cfp::class, $cfp);
        self::assertSame($array['name'], $cfp->conferenceName);
        self::assertSame($array['city'], $cfp->location);
        self::assertSame(20.0, $cfp->latitude);
        self::assertSame(10.0, $cfp->longitude);
        self::assertSame('Europe/Berlin', $cfp->timezone);
        self::assertEquals($startDate, $cfp->eventStartDate);
        self::assertEquals($endDate, $cfp->eventEndDate);
        self::assertEquals($cfpEndDate, $cfp->dateEnd);
        self::assertSame($array['url'], $cfp->conferenceUri);
        self::assertSame($array['cfpUrl'], $cfp->uri);
    }

    public function testConstruction()
    {
        self::assertInstanceOf(ConferenceParser::class, $this->conferenceParser);
    }
}
