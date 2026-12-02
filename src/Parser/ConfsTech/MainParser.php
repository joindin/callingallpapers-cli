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

use DateTimeImmutable;
use GuzzleHttp\Client;

class MainParser
{
    private $yearParser;

    private $client;

    private $startYear;

    public function __construct(
        YearParser $yearParser,
        Client $client,
        string $startYear
    ) {
        $this->yearParser = $yearParser;
        $this->client     = $client;
        $this->startYear  = $startYear;
    }

    public function __invoke()
    {
        $years = $this->client->request(
            'GET',
            'https://api.github.com/repos/tech-conferences/conference-data/contents/conferences'
        );

        $years = json_decode($years->getBody()->getContents(), true);
        foreach ($years as $year) {
            if ($year['name'] < $this->startYear) {
                continue;
            }
            ($this->yearParser)($year['url']);
        }
    }
}
