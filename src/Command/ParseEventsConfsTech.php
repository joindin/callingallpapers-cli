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
use Callingallpapers\ErrorHandling\ErrorStore;
use Callingallpapers\Exception\UnverifiedUriException;
use Callingallpapers\Parser\ConfsTech\ConferenceParser;
use Callingallpapers\Parser\ConfsTechParser;
use Callingallpapers\Parser\JoindinCfpParser;
use Callingallpapers\Parser\Lanyrd\LanyrdCfpParser;
use Callingallpapers\Parser\PapercallIo\PapercallIoParserFactory;
use Callingallpapers\ResultKeeper\ConsoleOutputResultKeeper;
use Callingallpapers\ResultKeeper\ResultKeeper;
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
use Symfony\Component\Console\Style\SymfonyStyle;

class ParseEventsConfsTech extends Command
{
    protected function configure(): void
    {
        $this->setName("parseCfPs:confs.tech")
             ->setDescription("Retrieve CfPs from Confs.tech ony and parse them")
             ->setHelp(<<<EOT
Get details about CfPs from https://confs.tech

Usage:

<info>callingallpapers parseCfPs:confs.tech<env></info>
EOT
             );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $header_style = new OutputFormatterStyle('white', 'green', array('bold'));
        $style = new SymfonyStyle($input, $output);
        $output->getFormatter()->setStyle('header', $header_style);

        $config = ConfigService::fromEnvironment();

        $client = new Client([
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'token ' . $config->get('github.token'),
            ],
        ]);

        $resultKeeper = new ConsoleOutputResultKeeper($style);
        $writer = new ApiCfpWriter($config->get('event_api_url'), $config->get('event_api_token'), $client);
        $writer->setOutput($output);
        $writer->setResultKeeper($resultKeeper);

        $style->comment('Starting to parse Confs.tech');

        // Set CfP-Filters
        $filter = new FilterList();
        $filter->add(new FollowUriRedirect(['conferenceUri'], $client));
        $filter->add(new StripParamsFromUri(['conferenceUri']));
        $writer->setFilter($filter);

        $timezoneService = new TimezoneService($client, $config->get('timezonedb_token'));
        $geolocationService = new GeolocationService($client);

        // Parse Confs.tech
        $conferenceParser = new ConferenceParser($geolocationService, $timezoneService);
        $factory = new ConfsTechParserFactory($conferenceParser, $client, $writer);
        $parser = new ConfsTechParser($factory);
        $parser->parse($writer);

        $style->newLine(2);

        $items = [];
        foreach ($resultKeeper->getCreated() as $created) {
            $items[] = $created->getConference();
        }

        if ($items) {
            $style->writeln('Added these new Conferences:');
            $style->listing($items);
        }

        $items = [];
        foreach ($resultKeeper->getUpdated() as $updated) {
            $items[] = $updated->getConference();
        }

        if ($items) {
            $style->writeln('Updated these Conferences:');
            $style->listing($items);
        }

        $items = [];
        foreach ($resultKeeper->getFailed() as $failed) {
            $items[] = sprintf(
                '%1$s (%2$s)',
                $failed->getConference(),
                $failed->getMessage()
            );
        }

        foreach ($resultKeeper->getErrored() as $errored) {
            $items[] = sprintf(
                '%1$s (%2$s)',
                $errored->getConference(),
                $errored->getMessage()
            );
        }

        if ($items) {
            $style->writeln('There where issues with these conferences:');
            $style->listing($items);
        }

        return Command::SUCCESS;
    }
}
