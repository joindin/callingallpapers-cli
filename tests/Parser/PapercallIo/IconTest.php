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

namespace CallingallpapersTest\Cli\Parser\PapercallIo;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Parser\PapercallIo\Icon;
use Callingallpapers\Parser\PapercallIo\Xhtml;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Icon::class)]
#[UsesClass(Xhtml::class)]
#[UsesClass(Cfp::class)]
class IconTest extends TestCase
{
    #[DataProvider('iconParserProvider')]
    public function testThatIconUriIsParsedCorrectlyFromNode($file, $url)
    {
        $parser = new Icon();
        $cfp = new Cfp();

        $dom = Xhtml::load($file);
        $dom1 = Xhtml::load(__DIR__ . '/_assets/index.html');
        $xpath = Xhtml::xpath($dom1);
        $nodes = $xpath->query("//h:div[contains(@class,'main')]/h:div[@class='container'][2]//h:div[@class='box']");
        $node = $nodes[0];

        $newcfp = $parser->parse($dom, $node, $cfp);

        $this->assertSame($newcfp, $cfp);
        $this->assertEquals($url, $newcfp->iconUri);
    }

    public static function iconParserProvider()
    {
        return [
            [__DIR__ . '/_assets/conf3.html', 'https://papercallio-production.s3.amazonaws.com/uploads/event/logo/420/mid_300_ex_logo_tito.jpg'],
            [__DIR__ . '/_assets/conf1.htm', 'https://papercallio-production.s3.amazonaws.com/uploads/event/logo/285/mid_300_logo_grunge.png'],
        ];
    }
}
