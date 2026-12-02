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

namespace Callingallpapers\Parser;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Writer\WriterInterface;
use DateTimeImmutable;
use GuzzleHttp\Client;

class JoindinCfpParser implements ParserInterface
{

    public function parse(WriterInterface $writer): void
    {
        $uri = 'http://api.joind.in/v2.1/events?filter=cfp&verbose=yes';

        $client = new Client();
        $content = $client->request('GET', $uri)->getBody()->getContents();

        $content = json_decode($content, true);
        if (! is_array($content) || ! is_array($content['events'] ?? null)) {
            return;
        }

        foreach ($content['events'] as $event) {
            if (! is_array($event) || ! $this->text($event, 'cfp_url')) {
                continue;
            }
            $info = new Cfp();
            $info->conferenceName = $this->text($event, 'name');
            $info->conferenceUri = $this->text($event, 'href');
            if ($this->text($event, 'icon')) {
                $info->iconUri = 'https://joind.in/inc/img/event_icons/' . $this->text($event, 'icon');
            }
            $info->eventEndDate = new DateTimeImmutable($this->text($event, 'end_date'));
            $info->eventStartDate = new DateTimeImmutable($this->text($event, 'start_date'));
            $info->dateEnd = new DateTimeImmutable($this->text($event, 'cfp_end_date'));
            $info->dateStart = new DateTimeImmutable($this->text($event, 'cfp_start_date'));
            $info->description = $this->text($event, 'description');
            $info->location = $this->text($event, 'location');
            $info->latitude = $this->number($event, 'latitude');
            $info->longitude = $this->number($event, 'longitude');
            $info->tags = is_array($event['tags'] ?? null)
                ? array_values(array_filter($event['tags'], is_string(...)))
                : [];
            $info->uri = $this->text($event, 'cfp_url');
            $info->timezone = $this->text($event, 'tz_continent') . '/' . $this->text($event, 'tz_place');

            $writer->write($info, 'joind.in');
        }
    }

    /** @param array<mixed> $event */
    private function text(array $event, string $key): string
    {
        $value = $event[$key] ?? '';

        return is_string($value) ? $value : '';
    }

    /** @param array<mixed> $event */
    private function number(array $event, string $key): float
    {
        $value = $event[$key] ?? 0.0;

        return is_numeric($value) ? (float) $value : 0.0;
    }
}
