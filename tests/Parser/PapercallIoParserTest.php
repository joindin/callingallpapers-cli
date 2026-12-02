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

namespace CallingallpapersTest\Cli\Parser;

use Callingallpapers\Parser\PapercallIo\EventParser;
use Callingallpapers\Parser\PapercallIo\PapercallIoParser;
use Callingallpapers\Service\TimezoneService;
use Callingallpapers\Writer\WriterInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PapercallIoParser::class)]
class PapercallIoParserTest extends TestCase
{
    public function testThatParsingFirstPageWorks()
    {
        $this->markTestSkipped('This need smore investigation');
        $eventParser = $this->createMock(EventParser::class);
        $eventParser->expects($this->exactly(100))->method('parseEvent');

        $writer = $this->createMock(WriterInterface::class);
        $writer->expects($this->exactly(100))->method('write');

        $parser = new PapercallIoParser($eventParser);
        $parser->setStartUrl(__DIR__ . '/PapercallIo/_assets/index2.html');

        $parser->parse($writer);
    }
}
