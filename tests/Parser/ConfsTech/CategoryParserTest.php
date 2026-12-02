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
use Callingallpapers\Parser\ConfsTech\CategoryParser;
use Callingallpapers\Parser\ConfsTech\ConferenceParser;
use Callingallpapers\Writer\WriterInterface;
use GuzzleHttp\Client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

#[CoversClass(CategoryParser::class)]
#[UsesClass(Cfp::class)]
class CategoryParserTest extends TestCase
{
    public function testConstructor()
    {
        $parser = new CategoryParser(
            $this->createStub(ConferenceParser::class),
            $this->createStub(Client::class),
            $this->createStub(WriterInterface::class)
        );

        self::assertInstanceOf(CategoryParser::class, $parser);
    }

    public function testInvokation()
    {
        $body = $this->createStub(StreamInterface::class);
        $body->method('getContents')->willReturn(json_encode([[
            'cfpEndDate' => 'foo',
        ],[]]));

        $response = $this->createStub(ResponseInterface::class);
        $response->method('getBody')->willReturn($body);

        $client = $this->createMock(Client::class);
        $client->expects($this->once())->method('request')->with('GET', 'https://test.example.com')->willReturn($response);

        $cfp = new Cfp();
        $conferenceParser = $this->createMock(ConferenceParser::class);
        $conferenceParser->expects($this->once())->method('__invoke')->willReturn($cfp);

        $writer = $this->createMock(WriterInterface::class);
        $writer->expects($this->once())->method('write')->with($this->identicalTo($cfp), 'confs.tech');

        $parser = new CategoryParser($conferenceParser, $client, $writer);

        self::assertNull($parser('category', 'https://test.example.com'));
        self::assertSame(['category'], $cfp->tags);
    }
}
