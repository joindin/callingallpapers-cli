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

namespace CallingallpapersTest\Cli\Reader;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Entity\CfpList;
use Callingallpapers\Reader\ApiCfpReader;
use DateInterval;
use DateTimeImmutable;
use DateTimeZone;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

#[CoversClass(ApiCfpReader::class)]
#[UsesClass(Cfp::class)]
#[UsesClass(CfpList::class)]
final class ApiCfpReaderTest extends TestCase
{
    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    public function testItSearchesForCfpsEndingInTheInterval(): void
    {
        $reader = $this->reader(new Response(200, [], '{"cfps": []}'));

        $reader->getCfpsEndingWithinInterval(
            new DateInterval('PT1H'),
            new DateTimeImmutable('2027-03-31 23:00', new DateTimeZone('Europe/Berlin'))
        );

        self::assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        self::assertSame(
            'https://api.example.org/v1/search'
            . '?date_cfp_end[]=2027-03-31T21:00:00+00:00'
            . '&date_cfp_end_compare[]=>'
            . '&date_cfp_end[]=2027-03-31T22:00:00+00:00'
            . '&date_cfp_end_compare[]=<',
            urldecode((string) $request->getUri())
        );
    }

    public function testItMapsTheCfpsInTheirTimezone(): void
    {
        $reader = $this->reader(new Response(200, [], (string) json_encode([
            'cfps' => [[
                'name' => 'PHPConf',
                'eventUri' => 'https://conf.example.org',
                'uri' => 'https://conf.example.org/cfp',
                'description' => null,
                'location' => 'Munich',
                'latitude' => 48.1,
                'longitude' => 11.5,
                'iconUri' => '',
                'tags' => ['php', '', 'web'],
                'timezone' => 'Europe/Berlin',
                'dateCfpStart' => '2027-01-01T00:00:00+01:00',
                'dateCfpEnd' => '2027-03-31T23:59:00+02:00',
                'dateEventStart' => '2027-06-01T09:00:00+02:00',
                'dateEventEnd' => '2027-06-02T18:00:00+02:00',
            ]],
        ])));

        $cfps = $reader->getCfpsEndingWithinInterval(new DateInterval('PT1H'));

        self::assertCount(1, $cfps);
        $cfp = $cfps[0];
        self::assertInstanceOf(Cfp::class, $cfp);
        self::assertSame('PHPConf', $cfp->conferenceName);
        self::assertSame('', $cfp->description);
        self::assertSame(['php', 'web'], $cfp->tags);
        self::assertSame(48.1, $cfp->latitude);
        self::assertSame('Europe/Berlin', $cfp->dateEnd->getTimezone()->getName());
        self::assertSame('2027-03-31 23:59', $cfp->dateEnd->format('Y-m-d H:i'));
        self::assertSame('Europe/Berlin', $cfp->eventStartDate->getTimezone()->getName());
    }

    public function testInvalidJsonGivesAnEmptyList(): void
    {
        $reader = $this->reader(new Response(200, [], 'not json'));

        self::assertCount(
            0,
            $reader->getCfpsEndingWithinInterval(new DateInterval('PT1H'))
        );
    }

    private function reader(Response $response): ApiCfpReader
    {
        $stack = HandlerStack::create(new MockHandler([$response]));
        $stack->push(Middleware::history($this->history));

        return new ApiCfpReader(
            'https://api.example.org/v1/cfp',
            'token',
            new Client(['handler' => $stack])
        );
    }
}
