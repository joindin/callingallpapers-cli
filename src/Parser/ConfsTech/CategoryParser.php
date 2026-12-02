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

use Callingallpapers\ResultKeeper\ResultKeeper;
use Callingallpapers\Writer\WriterInterface;
use Exception;
use GuzzleHttp\Client;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class CategoryParser
{
    private $conferenceParser;

    private $writer;

    private $client;

    public function __construct(
        ConferenceParser $conferenceParser,
        Client $client,
        WriterInterface $writer
    ) {
        $this->conferenceParser = $conferenceParser;
        $this->writer           = $writer;
        $this->client           = $client;
    }

    public function __invoke(string $category, string $url)
    {
        $cat = $this->client->request('GET', $url);

        $cat = json_decode($cat->getBody()->getContents(), true);
        if (isset($cat['encoding']) && $cat['encoding'] === 'base64') {
            $cat = json_decode(base64_decode($cat['content']), true);
        }
        foreach ($cat as $conference) {
            if (! isset($conference['cfpEndDate'])) {
                continue;
            }
            try {
                $cfp = ($this->conferenceParser)($conference);
                $cfp->addTag($category);
                $this->writer->write($cfp, 'confs.tech');
            } catch (Exception $e) {
                // Nothing to be done. We just skip over.
            }
        }
    }
}
