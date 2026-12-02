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

namespace Callingallpapers\Service;

use GuzzleHttp\ClientInterface;

class TimezoneService
{
    public static ?int $lastAccess = null;

    protected string $uri = 'http://api.timezonedb.com/v2/get-time-zone?key=%1$s&format=json&by=position&lat=%2$s&lng=%3$s';

    public function __construct(
        protected ClientInterface $client,
        protected string $key
    ) {
    }

    public function getTimezoneForLocation(float $lat, float $lng): string
    {
        if (self::$lastAccess === time()) {
            sleep(1);
        }
        self::$lastAccess = time();
        try {
            $result = $this->client->request('GET', sprintf(
                $this->uri,
                $this->key,
                $lat,
                $lng
            ));
        } catch (\Exception $e) {
            return 'UTC';
        }

        $values = json_decode($result->getBody()->getContents(), true);

        if (! is_array($values) || ($values['status'] ?? null) !== 'OK') {
            return 'UTC';
        }

        $zone = $values['zoneName'] ?? null;

        return is_string($zone) ? $zone : 'UTC';
    }
}
