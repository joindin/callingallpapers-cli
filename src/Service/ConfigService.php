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

namespace Callingallpapers\Service;

use LogicException;
use RuntimeException;

use function getenv;
use function is_file;
use function parse_ini_file;

/**
 * Settings come from CAP_* environment variables first, then from
 * config/callingallpapers.ini.
 */
final readonly class ConfigService
{
    /** Ini key => environment variable. */
    private const array VARIABLES = [
        'event_api_url' => 'CAP_EVENT_API_URL',
        'event_api_token' => 'CAP_EVENT_API_TOKEN',
        'timezonedb_token' => 'CAP_TIMEZONEDB_TOKEN',
        'github.token' => 'CAP_GITHUB_TOKEN',
        'mastodon.instance' => 'CAP_MASTODON_INSTANCE',
        'mastodon.token' => 'CAP_MASTODON_TOKEN',
        'sessionize.apiKey' => 'CAP_SESSIONIZE_API_KEY',
    ];

    private const string INI_FILE = __DIR__ . '/../../config/callingallpapers.ini';

    /**
     * @param array<string, string> $environment
     * @param array<array-key, mixed> $ini
     */
    public function __construct(
        private array $environment,
        private array $ini,
    ) {
    }

    public static function fromEnvironment(string $iniFile = self::INI_FILE): self
    {
        $ini = is_file($iniFile) ? parse_ini_file($iniFile) : [];

        return new self(getenv(), $ini === false ? [] : $ini);
    }

    /**
     * @throws RuntimeException when the setting is missing or empty.
     */
    public function get(string $key): string
    {
        $variable = self::VARIABLES[$key] ?? throw new LogicException(
            sprintf('Unknown setting %1$s', $key)
        );

        $value = $this->environment[$variable] ?? $this->ini[$key] ?? '';
        if (! is_string($value) || $value === '') {
            throw new RuntimeException(sprintf(
                'Set %1$s or %2$s in config/callingallpapers.ini',
                $variable,
                $key
            ));
        }

        return $value;
    }
}
