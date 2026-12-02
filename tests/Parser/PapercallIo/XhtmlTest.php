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

declare(strict_types=1);

namespace CallingallpapersTest\Cli\Parser\PapercallIo;

use Callingallpapers\Parser\PapercallIo\Xhtml;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Xhtml::class)]
final class XhtmlTest extends TestCase
{
    public function testLoadReadsTheFileAsUtf8(): void
    {
        $document = Xhtml::load(__DIR__ . '/_assets/conf2.html');

        self::assertSame('UTF-8', $document->charset);
        self::assertStringContainsString(
            'we’re calling it',
            $document->body?->textContent ?? ''
        );
    }

    public function testXpathFindsElementsWithThePrefix(): void
    {
        $document = Xhtml::load(__DIR__ . '/_assets/conf2.html');

        $titles = Xhtml::xpath($document)->query(
            "//h:h1[contains(@class, 'subheader__title')]"
        );

        self::assertSame(1, $titles->length);
        self::assertSame(
            'React London 2017',
            trim($titles->item(0)->textContent ?? '')
        );
    }
}
