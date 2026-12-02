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

use Callingallpapers\Parser\ConfsTech\MainParser;
use Callingallpapers\Parser\ConfsTech\YearParser;
use GuzzleHttp\Client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

#[CoversClass(MainParser::class)]
class MainParserTest extends TestCase
{
    public function testConstruction()
    {
        $parser = new MainParser(
            $this->createStub(YearParser::class),
            $this->createStub(Client::class),
            '2018'
        );

        self::assertInstanceOf(MainParser::class, $parser);
    }

    public function testInvokation()
    {
        $body = $this->createStub(StreamInterface::class);
        $body->method('getContents')->willReturn('[
  {
    "name": "2017",
    "path": "conferences/2017",
    "sha": "c911c06be1ee15e692ff0c3d85842536dda45875",
    "size": 0,
    "url": "https://api.github.com/repos/tech-conferences/conference-data/contents/conferences/2017?ref=master",
    "html_url": "https://github.com/tech-conferences/conference-data/tree/master/conferences/2017",
    "git_url": "https://api.github.com/repos/tech-conferences/conference-data/git/trees/c911c06be1ee15e692ff0c3d85842536dda45875",
    "download_url": null,
    "type": "dir",
    "_links": {
      "self": "https://api.github.com/repos/tech-conferences/conference-data/contents/conferences/2017?ref=master",
      "git": "https://api.github.com/repos/tech-conferences/conference-data/git/trees/c911c06be1ee15e692ff0c3d85842536dda45875",
      "html": "https://github.com/tech-conferences/conference-data/tree/master/conferences/2017"
    }
  },
  {
    "name": "2018",
    "path": "conferences/2018",
    "sha": "ec2ff7617ccd40bb299e72546025362bf8f3a2e2",
    "size": 0,
    "url": "https://api.github.com/repos/tech-conferences/conference-data/contents/conferences/2018?ref=master",
    "html_url": "https://github.com/tech-conferences/conference-data/tree/master/conferences/2018",
    "git_url": "https://api.github.com/repos/tech-conferences/conference-data/git/trees/ec2ff7617ccd40bb299e72546025362bf8f3a2e2",
    "download_url": null,
    "type": "dir",
    "_links": {
      "self": "https://api.github.com/repos/tech-conferences/conference-data/contents/conferences/2018?ref=master",
      "git": "https://api.github.com/repos/tech-conferences/conference-data/git/trees/ec2ff7617ccd40bb299e72546025362bf8f3a2e2",
      "html": "https://github.com/tech-conferences/conference-data/tree/master/conferences/2018"
    }
  },
  {
    "name": "2019",
    "path": "conferences/2019",
    "sha": "6ea152d2c98143f2db3fc284f60be42ac7de5e94",
    "size": 0,
    "url": "https://api.github.com/repos/tech-conferences/conference-data/contents/conferences/2019?ref=master",
    "html_url": "https://github.com/tech-conferences/conference-data/tree/master/conferences/2019",
    "git_url": "https://api.github.com/repos/tech-conferences/conference-data/git/trees/6ea152d2c98143f2db3fc284f60be42ac7de5e94",
    "download_url": null,
    "type": "dir",
    "_links": {
      "self": "https://api.github.com/repos/tech-conferences/conference-data/contents/conferences/2019?ref=master",
      "git": "https://api.github.com/repos/tech-conferences/conference-data/git/trees/6ea152d2c98143f2db3fc284f60be42ac7de5e94",
      "html": "https://github.com/tech-conferences/conference-data/tree/master/conferences/2019"
    }
  }
]');

        $response = $this->createStub(ResponseInterface::class);
        $response->method('getBody')->willReturn($body);

        $client = $this->createMock(Client::class);
        $client->expects($this->once())->method('request')->with(
            'GET',
            'https://api.github.com/repos/tech-conferences/conference-data/contents/conferences'
        )->willReturn($response);

        $years = [];
        $yearParser = $this->createMock(YearParser::class);
        $yearParser->expects($this->exactly(2))->method('__invoke')->willReturnCallback(
            function (string $url) use (&$years): void {
                $years[] = $url;
            }
        );

        $parser = new MainParser($yearParser, $client, '2018');

        self::assertNull($parser());
        self::assertSame([
            'https://api.github.com/repos/tech-conferences/conference-data/contents/conferences/2018?ref=master',
            'https://api.github.com/repos/tech-conferences/conference-data/contents/conferences/2019?ref=master',
        ], $years);
    }
}
