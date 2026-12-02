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
use Callingallpapers\Parser\PapercallIo\EventUri;
use Callingallpapers\Parser\PapercallIo\Tags;
use Callingallpapers\Parser\PapercallIo\Xhtml;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Tags::class)]
#[UsesClass(Xhtml::class)]
#[UsesClass(Cfp::class)]
class TagsTest extends TestCase
{
    #[DataProvider('tagsProvider')]
    public function testThatTagsAreParsedCorrectlyFromNode($file, $expected)
    {
        $parser = new Tags();
        $cfp = new Cfp();

        $dom = Xhtml::load(__DIR__ . '/_assets/' . $file);
        $dom1 = Xhtml::load(__DIR__ . '/_assets/index.html');
        $xpath = Xhtml::xpath($dom1);
        $nodes = $xpath->query("//h:div[contains(@class,'main')]/h:div[@class='container'][2]//h:div[@class='box']");
        $node = $nodes[0];

        $newcfp = $parser->parse($dom, $node, $cfp);

        $this->assertSame($newcfp, $cfp);
        $this->assertEquals($expected, $newcfp->tags);
    }

    public static function tagsProvider()
    {
        return [
            ['conf3.html', ['Packaging', 'Otp', 'Concurrency', 'Best practices', 'Deployment', 'Nerves', 'Ecto', 'Phoenix', 'Elixir', 'Advanced', 'Intermediate', 'Beginner']],
            ['conf4.html', ['Tool release', 'Open source', 'Devsecops', 'Devops', 'New zealand', 'Iot', 'Zero-day', 'Hardware', 'Education', 'Mobile', 'Webapp', 'Software', 'Network', 'Technology', 'People', 'Managing', 'Hunting', 'Defending', 'Building', 'Breaking', 'Security culture', 'Awareness', 'Risk management', 'Business risk', 'Cybersecurity', 'Contempt culture', 'Diversity', 'Red team', 'Purple team', 'Blue team', 'Defence', 'Strategy']],
        ];
    }
}
