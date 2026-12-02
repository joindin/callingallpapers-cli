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

namespace CallingallpapersTest\Cli\Subcommands\Sessionize;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Entity\Geolocation;
use Callingallpapers\Service\GeolocationService;
use Callingallpapers\Service\ServiceContainer;
use Callingallpapers\Service\TimezoneService;
use Callingallpapers\Subcommands\Sessionize\Parser\ClosingDate;
use Callingallpapers\Subcommands\Sessionize\Parser\Description;
use Callingallpapers\Subcommands\Sessionize\Parser\EntryParser;
use Callingallpapers\Subcommands\Sessionize\Parser\EventEndDate;
use Callingallpapers\Subcommands\Sessionize\Parser\EventName;
use Callingallpapers\Subcommands\Sessionize\Parser\EventStartDate;
use Callingallpapers\Subcommands\Sessionize\Parser\EventUri;
use Callingallpapers\Subcommands\Sessionize\Parser\IconUri;
use Callingallpapers\Subcommands\Sessionize\Parser\Location;
use Callingallpapers\Subcommands\Sessionize\Parser\OpeningDate;
use GuzzleHttp\Client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(EntryParser::class)]
#[UsesClass(Cfp::class)]
#[UsesClass(Geolocation::class)]
#[UsesClass(ServiceContainer::class)]
#[UsesClass(ClosingDate::class)]
#[UsesClass(Description::class)]
#[UsesClass(EventEndDate::class)]
#[UsesClass(EventName::class)]
#[UsesClass(EventStartDate::class)]
#[UsesClass(EventUri::class)]
#[UsesClass(IconUri::class)]
#[UsesClass(Location::class)]
#[UsesClass(OpeningDate::class)]
class IntegrationTest extends TestCase
{
    public function testParsingOfAvailableAssets()
    {
        $cfp = new Cfp();

        /** @var TimezoneService */
        $timezoneService = $this->createStub(TimezoneService::class);
        $timezoneService->method('getTimezoneForLocation')->willReturn('Europe/Paris');

        /** @var GeolocationService $geolocationService */
        $geolocationService = $this->createStub(GeolocationService::class);
        $geolocationService->method('getLocationForAddress')->willReturn(new Geolocation(12.23, 23.34));

        $serviceContainer = new ServiceContainer(
            $timezoneService,
            $geolocationService,
            $this->createStub(Client::class)
        );
        $parser = new EntryParser($cfp, $serviceContainer);

        $result = $parser->parse('https://sessionize.com/kanddinsky-2018/');

        self::assertEquals('KanDDDinsky', $result->conferenceName);
        self::assertStringContainsString('The KanDDDinsky Team', $result->description);
    }
}
