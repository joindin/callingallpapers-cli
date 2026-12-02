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

namespace CallingallpapersTest\Cli\Service;

use Callingallpapers\Service\ConfigService;
use LogicException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[CoversClass(ConfigService::class)]
final class ConfigServiceTest extends TestCase
{
    public function testTheEnvironmentWinsOverTheIniFile(): void
    {
        $config = new ConfigService(
            ['CAP_EVENT_API_TOKEN' => 'from-env'],
            ['event_api_token' => 'from-ini'],
        );

        self::assertSame('from-env', $config->get('event_api_token'));
    }

    public function testTheIniFileIsTheFallback(): void
    {
        $config = new ConfigService([], ['github.token' => 'from-ini']);

        self::assertSame('from-ini', $config->get('github.token'));
    }

    public function testAMissingSettingThrows(): void
    {
        $config = new ConfigService([], []);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Set CAP_MASTODON_TOKEN or mastodon.token in '
            . 'config/callingallpapers.ini'
        );

        $config->get('mastodon.token');
    }

    public function testAnEmptySettingThrows(): void
    {
        $config = new ConfigService(
            ['CAP_TIMEZONEDB_TOKEN' => ''],
            ['timezonedb_token' => 'from-ini'],
        );

        $this->expectException(RuntimeException::class);

        $config->get('timezonedb_token');
    }

    public function testAnUnknownKeyIsAProgrammingError(): void
    {
        $config = new ConfigService([], ['twitter.token' => 'x']);

        $this->expectException(LogicException::class);

        $config->get('twitter.token');
    }

    public function testFromEnvironmentReadsTheIniFile(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'cap');
        self::assertIsString($file);
        file_put_contents($file, "sessionize.apiKey = \"key\"\n");

        try {
            $config = ConfigService::fromEnvironment($file);
            self::assertSame('key', $config->get('sessionize.apiKey'));
        } finally {
            unlink($file);
        }
    }

    public function testFromEnvironmentWorksWithoutAnIniFile(): void
    {
        $config = ConfigService::fromEnvironment('/does/not/exist.ini');

        $this->expectException(RuntimeException::class);

        $config->get('sessionize.apiKey');
    }
}
