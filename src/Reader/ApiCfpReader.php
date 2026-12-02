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

namespace Callingallpapers\Reader;

use Callingallpapers\Entity\Cfp;
use Callingallpapers\Entity\CfpList;
use DateInterval;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;

class ApiCfpReader
{
    protected string $baseUri;

    protected ClientInterface $client;

    public function __construct(
        string $baseUri,
        protected string $bearerToken,
        ?ClientInterface $client = null
    ) {
        $this->baseUri = str_replace('/cfp', '', $baseUri);

        if (null === $client) {
            $client = new Client([
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);
        }
        $this->client = $client;
    }

    public function getCfpsEndingWithinInterval(DateInterval $interval, DateTimeInterface|null $date = null): CfpList
    {
        $date = DateTimeImmutable::createFromInterface($date ?? new DateTimeImmutable());

        $endDate = $date->add($interval);

        $list = new CfpList();

        try {
            $result = $this->client->request('GET', sprintf(
                '%s/search?date_cfp_end[]=%s&date_cfp_end_compare[]=%s&date_cfp_end[]=%s&date_cfp_end_compare[]=%s',
                $this->baseUri,
                urlencode($date->setTimezone(new DateTimeZone('UTC'))->format('c')),
                urlencode('>'),
                urlencode($endDate->setTimezone(new DateTimeZone('UTC'))->format('c')),
                urlencode('<')
            ), [
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);

            $items = json_decode($result->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Exception $e) {
            return $list;
        }

        if (! is_array($items) || ! is_array($items['cfps'] ?? null)) {
            return $list;
        }

        foreach ($items['cfps'] as $item) {
            if (! is_array($item)) {
                continue;
            }
            $cfp = new Cfp();
            $cfp->conferenceName = $this->text($item, 'name');
            $cfp->conferenceUri  = $this->text($item, 'eventUri');
            $cfp->description    = $this->text($item, 'description');
            $cfp->location       = $this->text($item, 'location');
            $cfp->latitude       = $this->number($item, 'latitude');
            $cfp->longitude      = $this->number($item, 'longitude');
            $cfp->iconUri        = $this->text($item, 'iconUri');
            $cfp->uri            = $this->text($item, 'uri');
            $cfp->tags           = is_array($item['tags'] ?? null)
                ? array_values(array_filter(
                    $item['tags'],
                    fn (mixed $tag): bool => is_string($tag) && $tag !== ''
                ))
                : [];
            $cfp->timezone       = $this->text($item, 'timezone');

            $tz = new DateTimeZone($cfp->timezone);

            $cfp->dateEnd        = $this->date($item, 'dateCfpEnd', $tz);
            $cfp->dateStart      = $this->date($item, 'dateCfpStart', $tz);
            $cfp->eventEndDate   = $this->date($item, 'dateEventEnd', $tz);
            $cfp->eventStartDate = $this->date($item, 'dateEventStart', $tz);

            $list->append($cfp);
        }

        return $list;
    }

    /** @param array<mixed> $item */
    private function text(array $item, string $key): string
    {
        $value = $item[$key] ?? '';

        return is_string($value) ? $value : '';
    }

    /** @param array<mixed> $item */
    private function number(array $item, string $key): float
    {
        $value = $item[$key] ?? 0.0;

        return is_numeric($value) ? (float) $value : 0.0;
    }

    /**
     * The API sends the time with the offset of the CfP's timezone;
     * this keeps the instant and sets the named timezone.
     *
     * @param array<mixed> $item
     */
    private function date(array $item, string $key, DateTimeZone $tz): DateTimeImmutable
    {
        return new DateTimeImmutable($this->text($item, $key))->setTimezone($tz);
    }
}
