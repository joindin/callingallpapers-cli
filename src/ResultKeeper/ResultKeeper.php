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

class ResultKeeper
{
    private $errors = [];

    private $failures = [];

    private $updated = [];

    private $created = [];

    public function add(Result $result)
    {
        switch (get_class($result)) {
            case Error::class:
                $this->addError($result);
                break;
            case Failure::class:
                $this->addFailure($result);
                break;
            case Created::class:
                $this->addCreated($result);
                break;
            case Updated::class:
                $this->addUpdated($result);
                break;
            default:
        }
    }

    public function addError(Error $error) : void
    {
        $this->errors[] = $error;
    }

    public function addFailure(Failure $failure) : void
    {
        $this->failures[] = $failure;
    }

    public function addCreated(Created $created) : void
    {
        $this->created[] = $created;
    }
    public function addUpdated(Updated $updated) : void
    {
        $this->updated[] = $updated;
    }

    /**
     * @return \Callingallpapers\ResultKeeper\Created[]
     */
    public function getCreated() : array
    {
        return $this->created;
    }

    /**
     * @return \Callingallpapers\ResultKeeper\Updated[]
     */
    public function getUpdated() : array
    {
        return $this->updated;
    }

    /**
     * @return \Callingallpapers\ResultKeeper\Failure[]
     */
    public function getFailed() : array
    {
        return $this->failures;
    }

    /**
     * @return \Callingallpapers\ResultKeeper\Error[]
     */
    public function getErrored() : array
    {
        return $this->errors;
    }
}
