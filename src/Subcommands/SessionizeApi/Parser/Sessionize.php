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

namespace Callingallpapers\Subcommands\SessionizeApi\Parser;

use Callingallpapers\Parser\ParserInterface;
use Callingallpapers\Service\ConfigService;
use Callingallpapers\Writer\WriterInterface;
use GuzzleHttp\Client;
use function json_decode;

class Sessionize implements ParserInterface
{
    public function __construct(
        private EntryParser $parser,
        private Client $client,
        private ConfigService $configService
    ) {
    }

    public function parse(WriterInterface $writer): void
    {
        $uri = 'https://sessionize.com/api/universal/open-cfps';

        $response = $this->client->get($uri, [
            'headers' => [
                'X-API-KEY' => $this->configService->get('sessionize.apiKey'),
            ],
        ]);

        $events = json_decode($response->getBody()->getContents(), true);

        /**
         * @var array<array{
         *      eventId: int,
         *      name: string,
         *      organizer: string,
         *      website?: string,
         *      cfpLink?: string,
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
         *  }> $events
         */
        foreach ($events as $event) {
            // when the event is a usergroup we ignore it.
            if ($event['isUserGroup'] === true) {
                continue;
            }

            // When the event is a test, we remove it
            if ($event['isTest'] === true) {
                continue;
            }

            // We are not interersted in events without a CFP-Url
            if (($event['cfpLink']??'') === '') {
                continue;
            }

            // We are not interested in Events without a website
            if (($event['website']??'') === '') {
                continue;
            }

            try {
                $cfp = $this->parser->parse($event);
                $writer->write($cfp, 'Sessionize');
            } catch (\Exception $e) {
                error_log($e->getMessage());
            }
        }
    }
}
