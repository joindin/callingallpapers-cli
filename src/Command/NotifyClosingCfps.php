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

namespace Callingallpapers\Command;

use Callingallpapers\Notification\MastodonNotifier;
use Callingallpapers\Notification\NotificationList;
use Callingallpapers\Reader\ApiCfpReader;
use Callingallpapers\Service\ConfigService;
use Callingallpapers\Service\MastodonNotifierClientFactory;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class NotifyClosingCfps extends Command
{
    protected function configure(): void
    {
        $this->setName("notifyClosingCfps")
             ->setDescription("Notify about CfPs that close within 24 hours")
             ->setHelp(<<<EOT
Notify about CfPs that are closing within 24 hours

Usage:

<info>callingallpapers notifyClosingCfp</info>
EOT
             );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $header_style = new OutputFormatterStyle('white', 'green', array('bold'));
        $output->getFormatter()->setStyle('header', $header_style);

        $config = ConfigService::fromEnvironment();
        $reader = new ApiCfpReader($config->get('event_api_url'), $config->get('event_api_token'));
        $cfps = $reader->getCfpsEndingWithinInterval(
            new \DateInterval('PT1H'),
            (new \DateTimeImmutable())->add(new \DateInterval('PT23H'))
        );

        $notifications = new NotificationList();
        $notifications->add(new MastodonNotifier(
            MastodonNotifierClientFactory::getClient($config)
        ));

        $notifications->notify($cfps);

        return Command::SUCCESS;
    }
}
