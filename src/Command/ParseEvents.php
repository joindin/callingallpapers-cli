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

use Callingallpapers\CfpFilter\FilterList;
use Callingallpapers\CfpFilter\FollowUriRedirect;
use Callingallpapers\CfpFilter\StripParamsFromUri;
use Callingallpapers\Exception\UnverifiedUriException;
use Callingallpapers\Parser\ConfsTech\ConferenceParser;
use Callingallpapers\Parser\ConfsTechParser;
use Callingallpapers\Parser\JoindinCfpParser;
use Callingallpapers\Parser\Lanyrd\LanyrdCfpParser;
use Callingallpapers\Parser\PapercallIo\PapercallIoParserFactory;
use Callingallpapers\Service\ConfigService;
use Callingallpapers\Service\ConfsTechParserFactory;
use Callingallpapers\Service\GeolocationService;
use Callingallpapers\Service\TimezoneService;
use Callingallpapers\Writer\ApiCfpWriter;
use GuzzleHttp\Client;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ParseEvents extends Command
{
    protected function configure(): void
    {
        $this->setName("parseCfPs")
             ->setDescription("Retrieve CfPs and parse them")
             ->setHelp(<<<EOT
Get details about CfPs from different sources

Usage:

<info>callingallpapers parseCfPs<env></info>
EOT
             );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $header_style = new OutputFormatterStyle('white', 'green', array('bold'));
        $output->getFormatter()->setStyle('header', $header_style);

        $client = new Client([
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);

        $config = ConfigService::fromEnvironment();
        $writer = new ApiCfpWriter($config->get('event_api_url'), $config->get('event_api_token'), $client);
        $writer->setOutput($output);

        // Set CfP-Filters
        $filter = new FilterList();
        $filter->add(new FollowUriRedirect(['conferenceUri'], $client));
        $filter->add(new StripParamsFromUri(['conferenceUri']));
        $writer->setFilter($filter);

        $timezoneService = new TimezoneService($client, $config->get('timezonedb_token'));

        $geolocationService = new GeolocationService($client);

        // Parse Papercall.io
        $parser = (new PapercallIoParserFactory($timezoneService, $geolocationService))();
        $parser->parse($writer);

        // Parse joind.in
        $parser = new JoindinCfpParser();
        $parser->parse($writer);

        return Command::SUCCESS;
    }
}
