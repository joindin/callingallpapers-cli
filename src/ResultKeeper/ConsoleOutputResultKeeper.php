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

namespace Callingallpapers\ResultKeeper;

use Symfony\Component\Console\Output\OutputInterface;

class ConsoleOutputResultKeeper extends ResultKeeper
{
    private $style;

    private $total;

    private $line;

    public function __construct(OutputInterface $style)
    {
        $this->style = $style;
        $this->total = 0;
        $this->line  = 0;
    }

    public function addError(Error $error) : void
    {
        parent::addError($error);
        $this->print('<fg=red>E</>');
    }

    public function addFailure(Failure $failure) : void
    {
        parent::addFailure($failure);
        $this->print('<fg=red>F</>');
    }

    public function addCreated(Created $created) : void
    {
        parent::addCreated($created);
        $this->print('<info>C</info>');
    }

    public function addUpdated(Updated $updated) : void
    {
        parent::addUpdated($updated);
        $this->print('<info>U</info>');
    }

    private function print(string $s) : void
    {
        $this->total++;
        $this->line++;

        $this->style->write($s);

        if ($this->line > 63) {
            $this->style->writeln(sprintf(
                '  %03d',
                $this->total
            ));
            $this->line = 0;
        }
    }
}
