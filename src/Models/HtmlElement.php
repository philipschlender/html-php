<?php

namespace Html\Models;

use Html\Exceptions\HtmlException;

class HtmlElement extends Element
{
    /**
     * @throws HtmlException
     */
    public function __construct()
    {
        parent::__construct('html');
    }

    /**
     * @throws HtmlException
     */
    public function toString(int $depth = 0): string
    {
        if (0 !== $depth) {
            throw new HtmlException('The depth must be equal to 0.');
        }

        return sprintf("<!doctype html>\n%s", parent::toString($depth));
    }
}
