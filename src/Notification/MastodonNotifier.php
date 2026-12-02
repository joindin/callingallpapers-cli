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

namespace Callingallpapers\Notification;

use Callingallpapers\Entity\Cfp;
use GuzzleHttp\ClientInterface;

class MastodonNotifier implements NotificationInterface
{
    public function __construct(protected ClientInterface $client)
    {
    }

    public function notify(Cfp $cfp): void
    {
        $name = $this->shortenName($cfp->conferenceName);
        $tags = '';
        if ($cfp->tags !== []) {
            $tags = ' #' . implode(' #', $cfp->tags);
        }

        $notificationString = sprintf(
            <<<'NOTIFICATION'
            24 hours until the CfP for "%1$s" closes: %2$s

            #cfp #conference%3$s
            NOTIFICATION,
            $name,
            $cfp->uri,
            $tags
        );

        // https://docs.joinmastodon.org/methods/statuses/#create
        $this->client->request('POST', '/api/v1/statuses', [
            'form_params' => [
                'status' => $notificationString,
                'visibility' => 'public',
            ],
        ]);
    }

    protected function shortenName(string $name): string
    {
        if (strlen($name) < 70) {
            return $name;
        }
        return substr($name, 0, 69) . '…';
    }
}
