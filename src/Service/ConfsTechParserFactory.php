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

namespace Callingallpapers\Service;

use Callingallpapers\Parser\ConfsTech\CategoryParser;
use Callingallpapers\Parser\ConfsTech\ConferenceParser;
use Callingallpapers\Parser\ConfsTech\MainParser;
use Callingallpapers\Parser\ConfsTech\YearParser;
use Callingallpapers\Writer\WriterInterface;
use DateTimeImmutable;
use GuzzleHttp\Client;
use Symfony\Component\Console\Output\OutputInterface;

class ConfsTechParserFactory
{
    private $client;

    private $conferenceParser;

    private $output;

    public function __construct(
        ConferenceParser $conferenceParser,
        Client $client,
        WriterInterface $output
    ) {
        $this->client = $client;
        $this->conferenceParser = $conferenceParser;
        $this->output = $output;
    }

    public function createParser(WriterInterface $writer) : MainParser
    {
        $catParser  = new CategoryParser($this->conferenceParser, $this->client, $this->output);
        $yearParser = new YearParser($catParser, $this->client);

        return new MainParser(
            $yearParser,
            $this->client,
            (new DateTimeImmutable())->format('Y')
        );
    }
}
