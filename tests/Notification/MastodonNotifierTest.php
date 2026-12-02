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

namespace CallingallpapersTest\Cli\Notification;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Notification\MastodonNotifier;
use Callingallpapers\Service\ConfigService;
use Callingallpapers\Service\MastodonNotifierClientFactory;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

#[CoversClass(MastodonNotifier::class)]
#[CoversClass(MastodonNotifierClientFactory::class)]
#[UsesClass(Cfp::class)]
#[UsesClass(ConfigService::class)]
final class MastodonNotifierTest extends TestCase
{
    public function testItPostsAPublicStatusToTheInstance(): void
    {
        /** @var list<array{request: RequestInterface}> $history */
        $history = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(
                200,
                ['Content-Type' => 'application/json'],
                '{"id": "1"}'
            ),
        ]));
        $stack->push(Middleware::history($history));

        $client = MastodonNotifierClientFactory::getClient(
            new ConfigService([], [
                'mastodon.instance' => 'https://social.example.org',
                'mastodon.token' => 'secret',
            ]),
            $stack
        );

        $cfp = new Cfp();
        $cfp->conferenceName = 'PHPConf';
        $cfp->uri = 'https://example.org/cfp';
        $cfp->tags = ['php'];

        new MastodonNotifier($client)->notify($cfp);

        self::assertCount(1, $history);
        $request = $history[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://social.example.org/api/v1/statuses',
            (string) $request->getUri()
        );
        self::assertSame(
            'Bearer secret',
            $request->getHeaderLine('Authorization')
        );
        parse_str((string) $request->getBody(), $form);
        self::assertSame('public', $form['visibility'] ?? null);
        self::assertSame(
            "24 hours until the CfP for \"PHPConf\" closes: "
            . "https://example.org/cfp\n\n#cfp #conference #php",
            $form['status'] ?? null
        );
    }
}
