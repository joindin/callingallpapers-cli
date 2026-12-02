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

namespace Callingallpapers\Parser\PapercallIo;

use Callingallpapers\Parser\ParserInterface;
use Callingallpapers\Writer\WriterInterface;

class PapercallIoParser implements ParserInterface
{
    const SOURCE = 'papercallio';

    private string $uri = 'https://www.papercall.io/events?open-cfps=true&page=%1$s';

    public function __construct(private EventParser $parser)
    {
    }

    public function setStartUrl(string $uri): void
    {
        $this->uri = $uri;
    }

    public function parse(WriterInterface $writer): void
    {
        $i = 0;

        $pages = null;

        do {
            $uri = sprintf($this->uri, $i+1);
            $dom = Xhtml::load($uri);
            $xpath = Xhtml::xpath($dom);

            if (null === $pages) {
                $p = $xpath->query("//h:ul[contains(@class,'pagination')]/h:li");
                $pages = $p->length - 2;
            }

            $nodes = $xpath->query("//h:div[contains(@class,'main')]/h:div[@class='container'][last()]//h:div[contains(@class,'event-list-detail')]");
            if ($nodes->length < 1) {
                continue;
            }

            foreach ($nodes as $node) {
                try {
                    $writer->write($this->parser->parseEvent($node), self::SOURCE);
                } catch (\Exception $e) {
                    // Do nothing
                }
            }
        } while (++$i < $pages);
    }
}
