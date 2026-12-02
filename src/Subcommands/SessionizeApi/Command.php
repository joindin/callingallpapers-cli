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

namespace Callingallpapers\Subcommands\SessionizeApi;

use Callingallpapers\Command\AbstractParseEvents;
use Callingallpapers\Parser\ParserInterface;
use Callingallpapers\Service\ConfigService;
use Callingallpapers\Service\ServiceContainer;
use Callingallpapers\Subcommands\SessionizeApi\Parser\EntryParser;
use Callingallpapers\Subcommands\SessionizeApi\Parser\Sessionize;
use function strtolower;

class Command extends AbstractParseEvents
{
    const NAME = 'SessionizeAPI';

    protected function getParser(ServiceContainer $serviceContainer) : ParserInterface
    {
        $parser = new EntryParser();

        return new Sessionize($parser, $serviceContainer->getClient(), ConfigService::fromEnvironment());
    }

    protected function getParserName() : string
    {
        return self::NAME;
    }

    protected function getParserId() : string
    {
        return strtolower($this->getParserName());
    }

    protected function getServiceUrl() : string
    {
        return 'https://sessionize.com';
    }
}
