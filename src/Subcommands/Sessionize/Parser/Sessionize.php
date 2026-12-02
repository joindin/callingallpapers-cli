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

namespace Callingallpapers\Subcommands\Sessionize\Parser;

use Callingallpapers\Parser\ParserInterface;
use Callingallpapers\Writer\WriterInterface;
use DOMDocument;
use DOMElement;
use DOMXPath;

class Sessionize implements ParserInterface
{
    public function __construct(private EntryParser $parser)
    {
    }

    public function parse(WriterInterface $writer): void
    {
        $uri = 'https://sessionize.com/sitemap/events.xml';

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->load($uri);
        $dom->preserveWhiteSpace = false;
        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('x', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $nodes = $xpath->query("//x:url");
        if ($nodes === false || $nodes->length < 1) {
            return;
        }

        foreach ($nodes as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }
            $priority = $node->getElementsByTagName('priority')->item(0);
            if ((float) $priority?->textContent <= 0.6) {
                continue;
            }

            $loc = $node->getElementsByTagName('loc')->item(0);

            if ($loc === null || ! $loc->textContent) {
                continue;
            }

            try {
                $cfp = $this->parser->parse($loc->textContent);
                $writer->write($cfp, 'Sessionize');
            } catch (\Exception $e) {
                error_log($e->getMEssage() . ' ' . $loc->textContent);
            }
        }
    }
}
